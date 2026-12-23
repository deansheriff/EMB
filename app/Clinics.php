<?php
declare(strict_types=1);

function valid_selar_link(string $link): bool
{
    return filter_var($link, FILTER_VALIDATE_URL)
        && parse_url($link, PHP_URL_SCHEME) === 'https'
        && parse_url($link, PHP_URL_USER) === null
        && preg_match('/^(?:[a-z0-9-]+\.)*selar\.(?:co|com)$/iD', (string) parse_url($link, PHP_URL_HOST)) === 1;
}

function published_clinics(string $search = '', bool $featuredOnly = false): array
{
    $month = date('Y-m-01');
    $parameters = [$month];
    $sql = "SELECT *, COALESCE(feature_month = ?, 0) AS featured
            FROM clinics WHERE status = 'published'";
    if ($featuredOnly) {
        $sql .= ' AND feature_month = ?';
        $parameters[] = $month;
    }
    if ($search !== '') {
        $sql .= " AND LOCATE(?, CONCAT_WS(' ', name, city, address, services)) > 0";
        $parameters[] = $search;
    }
    return query_all($sql . ' ORDER BY featured DESC, name, id', $parameters);
}

function admin_clinics(): void
{
    $id = (int) (is_post() ? ($_POST['id'] ?? 0) : ($_GET['edit'] ?? 0));
    if (is_post()) {
        verify_csrf();
    }
    $clinic = $id ? query_one('SELECT * FROM clinics WHERE id = ?', [$id]) : null;
    if ($id && !$clinic) {
        flash('error', 'That profile no longer exists.');
        redirect('/admin/clinics');
    }
    if (is_post()) {
        if ($id && ($_POST['action'] ?? '') === 'delete') {
            db()->prepare('DELETE FROM clinics WHERE id = ?')->execute([$id]);
            audit('delete', 'clinic', $id);
            flash('success', 'Profile removed.');
            redirect('/admin/clinics');
        }

        $fields = ['name'=>190, 'description'=>3000, 'services'=>2000, 'city'=>120,
            'address'=>500, 'phone'=>40, 'helpline'=>40, 'email'=>190, 'website_url'=>500,
            'recommendations'=>3000, 'image_alt'=>255, 'feature_month'=>7];
        $data = [];
        foreach ($fields as $key => $max) {
            $data[$key] = trim((string) ($_POST[$key] ?? ''));
        }
        $data['status'] = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft';
        // Keep campaign URLs stable when a facility changes its name.
        $data['slug'] = $clinic['slug'] ?? slugify(trim((string) ($_POST['slug'] ?? '')) ?: $data['name']);
        $data['image_path'] = $clinic['image_path'] ?? '';
        $error = null;
        try {
            foreach ($fields as $key => $max) {
                if (mb_strlen($data[$key]) > $max) {
                    throw new InvalidArgumentException("Please shorten the $key field to $max characters.");
                }
            }
            $required = $data['status'] === 'published'
                ? ['name','description','services','city','address','phone'] : ['name'];
            foreach ($required as $key) {
                if ($data[$key] === '') {
                    throw new InvalidArgumentException('Please complete the ' . $key . ' field.');
                }
            }
            if (strlen($data['slug']) > 190 || query_value('SELECT id FROM clinics WHERE slug = ? AND id <> ?', [$data['slug'], $id])) {
                throw new InvalidArgumentException('Choose a shorter, unique profile address.');
            }
            if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('Enter a valid contact email.');
            }
            foreach (['phone','helpline'] as $field) {
                if ($data[$field] !== '' && (!preg_match('/^\+?[0-9 ()-]+$/D', $data[$field]) || !preg_match('/\d/', $data[$field]))) {
                    throw new InvalidArgumentException('Use a single phone number for each contact line.');
                }
            }
            $website = $data['website_url'];
            if ($website !== '' && (!filter_var($website, FILTER_VALIDATE_URL) || parse_url($website, PHP_URL_SCHEME) !== 'https' || parse_url($website, PHP_URL_USER) !== null)) {
                throw new InvalidArgumentException('Enter an HTTPS website address.');
            }
            if ($data['feature_month'] !== '' && !preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $data['feature_month'])) {
                throw new InvalidArgumentException('Select a valid feature month.');
            }
            $upload = !empty($_FILES['image']['name']);
            if (isset($_POST['remove_image'])) {
                $data['image_path'] = $data['image_alt'] = '';
            } elseif (($data['image_path'] || $upload) && $data['image_alt'] === '') {
                throw new InvalidArgumentException('Describe the profile photo in the alt text field.');
            } elseif ($upload) {
                $data['image_path'] = MediaUploader::store($_FILES['image'], $data['image_alt'])['path'];
            }
        } catch (PDOException $exception) {
            throw $exception;
        } catch (InvalidArgumentException|RuntimeException $exception) {
            $error = $exception->getMessage();
        }
        if ($error === null) {
            $data['feature_month'] = $data['feature_month'] ? $data['feature_month'] . '-01' : null;
            // Column names come exclusively from the fixed field list above.
            $assignments = implode('=?, ', array_keys($data)) . '=?';
            $values = array_values($data);
            if ($id) {
                db()->prepare("UPDATE clinics SET $assignments WHERE id=?")->execute([...$values, $id]);
            } else {
                db()->prepare("INSERT INTO clinics SET $assignments")->execute($values);
                $id = (int) db()->lastInsertId();
            }
            audit('save', 'clinic', $id);
            flash('success', 'Profile saved.');
            redirect('/admin/clinics?edit=' . $id);
        }
        http_response_code(422);
        flash('error', $error);
        $clinic = $data + ['id' => $id];
    }
    $clinics = query_all('SELECT id, name, status, feature_month FROM clinics ORDER BY feature_month DESC, name');
    render('admin/clinics', compact('clinic', 'clinics') + ['title' => 'Clinics & hospitals'], 'admin');
}
