(() => {
  "use strict";

  const qs = (selector, root = document) => root.querySelector(selector);
  const qsa = (selector, root = document) => [...root.querySelectorAll(selector)];

  // External photos may not have dimensions until the browser loads them.
  qsa(".public-site main img").forEach((photo) => {
    const fitPhoto = () => photo.classList.toggle("portrait", photo.naturalHeight > photo.naturalWidth);
    if (photo.complete) fitPhoto();
    photo.addEventListener("load", fitPhoto);
  });

  // Inline form checks. The server applies the same rules and wording.
  const errorIdOf = (field) => field.dataset.errorId || `${field.id || field.name}-error`;
  const fieldProblem = (field) => {
    if (field.disabled && !field.dataset.errorId) return "";
    const value = field.value.trim();
    const choice = field.type === "radio" || field.type === "checkbox";
    const empty = field.type === "radio"
      ? !qsa(`input[name="${CSS.escape(field.name)}"]`, field.form).some((item) => item.checked)
      : field.type === "checkbox" ? !field.checked : value === "";
    const grantLabel = field.closest("[data-grant-field]")?.dataset.label;
    if (field.required && empty) return field.dataset.missing || (grantLabel ? `${grantLabel} is required.` : "This answer is needed.");
    if (choice || empty) return "";
    if (field.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return "Enter an email address like name@example.com.";
    if (field.minLength > 0 && value.length < field.minLength) return field.dataset.missing || `Write at least ${field.minLength} characters.`;
    return field.validity.valid ? "" : field.validationMessage;
  };
  const showProblem = (field, text) => {
    const id = errorIdOf(field);
    const peers = field.type === "radio" ? qsa(`input[name="${CSS.escape(field.name)}"]`, field.form)
      : field.dataset.errorId ? qsa(`[data-error-id="${id}"]`, field.form) : [field];
    let message = document.getElementById(id);
    if (text && !message) {
      message = document.createElement("p");
      message.className = "field-error";
      message.id = id;
      const label = field.type === "checkbox" && field.closest("label");
      if (label) label.after(message);
      else (field.closest(".form-field") && !field.dataset.errorId ? field.closest(".form-field") : field.closest("[data-field-group]") || field.parentElement).append(message);
    }
    if (message) {
      message.textContent = text;
      message.hidden = !text;
    }
    peers.forEach((peer) => {
      const others = (peer.getAttribute("aria-describedby") || "").split(" ").filter((item) => item && item !== id);
      if (text) {
        peer.setAttribute("aria-invalid", "true");
        others.unshift(id);
      } else peer.removeAttribute("aria-invalid");
      if (others.length) peer.setAttribute("aria-describedby", others.join(" "));
      else peer.removeAttribute("aria-describedby");
    });
  };
  /** Shows every problem and returns the first field that needs attention. */
  const checkFields = (fields) => {
    let first = null;
    const seen = new Set();
    fields.forEach((field) => {
      if (!field.name || ["hidden", "submit", "button"].includes(field.type) || field.classList.contains("honeypot")) return;
      const id = errorIdOf(field);
      const problem = fieldProblem(field);
      // Fields sharing one message keep the first problem found.
      if (!seen.has(id)) showProblem(field, problem);
      if (problem) {
        seen.add(id);
        first = first || field;
      }
    });
    return first;
  };
  const focusField = (field) => {
    const picker = field.closest("[data-date-fields][hidden]")?.parentElement.querySelector("[data-calendar]");
    const target = picker ? qs("[data-time-options] button, [data-days] button:enabled", picker) || field : field;
    target.focus({ preventScroll: true });
    (field.closest("[data-field-group]") && picker ? picker : field.closest(".form-field, label") || field).scrollIntoView({ block: "center" });
  };
  const recheck = (event) => {
    if (event.target.getAttribute?.("aria-invalid") === "true") showProblem(event.target, fieldProblem(event.target));
  };
  const setBusy = (form) => {
    const button = [...form.elements].find((item) => item.type === "submit" && item.dataset.busy);
    if (!button) return;
    button.dataset.label = button.textContent;
    button.textContent = button.dataset.busy;
    button.disabled = true;
  };
  // Going back from checkout can restore the page as it was left.
  window.addEventListener("pageshow", (event) => {
    if (event.persisted) qsa("button[data-label]").forEach((button) => {
      button.textContent = button.dataset.label;
      button.disabled = false;
      delete button.dataset.label;
    });
  });
  qsa("[data-checked-form]").forEach((form) => {
    form.noValidate = true;
    form.addEventListener("input", recheck);
    form.addEventListener("change", recheck);
    form.addEventListener("submit", (event) => {
      const problem = checkFields([...form.elements]);
      if (problem) {
        event.preventDefault();
        focusField(problem);
        return;
      }
      setBusy(form);
    });
  });

  const menuButton = qs("[data-menu-button]");
  const siteNav = qs("#site-nav");
  if (menuButton && siteNav) {
    const closeSiteMenu = () => {
      siteNav.classList.remove("is-open");
      menuButton.setAttribute("aria-expanded", "false");
      menuButton.setAttribute("aria-label", "Open navigation");
    };
    menuButton.addEventListener("click", () => {
      const open = siteNav.classList.toggle("is-open");
      menuButton.setAttribute("aria-expanded", String(open));
      menuButton.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
    });
    qsa("a", siteNav).forEach((link) => link.addEventListener("click", () => {
      siteNav.classList.remove("is-open");
      menuButton.setAttribute("aria-expanded", "false");
      menuButton.setAttribute("aria-label", "Open navigation");
    }));
    document.addEventListener("click", (event) => {
      if (!siteNav.classList.contains("is-open") || siteNav.contains(event.target) || menuButton.contains(event.target)) return;
      closeSiteMenu();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape" || !siteNav.classList.contains("is-open")) return;
      closeSiteMenu();
      menuButton.focus();
    });
    window.addEventListener("resize", () => {
      if (window.innerWidth >= 1024) closeSiteMenu();
    }, { passive: true });
  }

  qs("[data-history-back]")?.addEventListener("click", () => history.back());

  const adminButton = qs("[data-admin-menu]");
  const adminSidebar = qs("#admin-sidebar");
  if (adminButton && adminSidebar) {
    const closeAdminMenu = () => {
      adminSidebar.classList.remove("is-open");
      adminButton.setAttribute("aria-expanded", "false");
      adminButton.setAttribute("aria-label", "Open admin navigation");
    };
    adminButton.addEventListener("click", () => {
      const open = adminSidebar.classList.toggle("is-open");
      adminButton.setAttribute("aria-expanded", String(open));
      adminButton.setAttribute("aria-label", open ? "Close admin navigation" : "Open admin navigation");
    });
    qsa("a", adminSidebar).forEach((link) => link.addEventListener("click", () => {
      adminSidebar.classList.remove("is-open");
      adminButton.setAttribute("aria-expanded", "false");
      adminButton.setAttribute("aria-label", "Open admin navigation");
    }));
    document.addEventListener("click", (event) => {
      if (!adminSidebar.classList.contains("is-open") || adminSidebar.contains(event.target) || adminButton.contains(event.target)) return;
      closeAdminMenu();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && adminSidebar.classList.contains("is-open")) closeAdminMenu();
    });
    window.addEventListener("resize", () => {
      if (window.innerWidth >= 1024) closeAdminMenu();
    }, { passive: true });
  }

  const header = qs("[data-header]");
  if (header) {
    const updateHeader = () => header.classList.toggle("is-scrolled", window.scrollY > 8);
    updateHeader();
    window.addEventListener("scroll", updateHeader, { passive: true });
  }

  const hero = qs("[data-hero]");
  if (hero) {
    const slides = qsa("[data-hero-slide]", hero);
    let index = 0;
    const status = qs("[data-hero-status]", hero);
    const show = (next) => {
      index = (next + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.classList.toggle("is-active", i === index);
        slide.setAttribute("aria-hidden", String(i !== index));
        slide.inert = i !== index;
      });
      if (status) status.textContent = `${index + 1} / ${slides.length}`;
    };
    qs("[data-hero-prev]", hero)?.addEventListener("click", () => show(index - 1));
    qs("[data-hero-next]", hero)?.addEventListener("click", () => show(index + 1));
  }

  const viewer = qs("[data-photo-viewer]");
  if (viewer?.showModal) {
    const photos = qsa("[data-gallery-photo]");
    const preview = qs("img", viewer);
    let active = 0;
    const selectPhoto = index => {
      active = (index + photos.length) % photos.length;
      preview.src = photos[active].href;
      preview.alt = qs("img", photos[active]).alt;
      qs("span", viewer).textContent = (active + 1) + " / " + photos.length + " · " + preview.alt;
    };
    photos.forEach((photo, i) => photo.addEventListener("click", event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey) return;
      event.preventDefault();
      selectPhoto(i);
      viewer.showModal();
    }));
    qs("[data-photo-close]", viewer).onclick = () => viewer.close();
    qs("[data-photo-next]", viewer).onclick = () => selectPhoto(active + 1);
    qs("[data-photo-prev]", viewer).onclick = () => selectPhoto(active - 1);
    viewer.addEventListener("keydown", event => {
      if (event.key === "ArrowRight") selectPhoto(active + 1);
      if (event.key === "ArrowLeft") selectPhoto(active - 1);
    });
  }

  const testimonials = qs("[data-testimonials]");
  if (testimonials) {
    const items = qsa("[data-testimonial]", testimonials);
    const storyStatus = qs("[data-testimonial-status]", testimonials);
    let current = 0;
    const show = (next) => {
      current = (next + items.length) % items.length;
      items.forEach((item, i) => {
        item.classList.toggle("is-active", i === current);
        item.setAttribute("aria-hidden", String(i !== current));
        item.inert = i !== current;
      });
      if (storyStatus) storyStatus.textContent = `${current + 1} / ${items.length}`;
    };
    qs("[data-testimonial-prev]", testimonials)?.addEventListener("click", () => show(current - 1));
    qs("[data-testimonial-next]", testimonials)?.addEventListener("click", () => show(current + 1));
  }

  qsa(".accordion-trigger").forEach((button) => {
    button.addEventListener("click", () => {
      const panel = button.parentElement.querySelector(".accordion-panel");
      const open = button.getAttribute("aria-expanded") === "true";
      button.setAttribute("aria-expanded", String(!open));
      button.querySelector("span").textContent = open ? "+" : "−";
      panel.hidden = open;
    });
  });

  const supportChat = qs("[data-support-chat]");
  if (supportChat) {
    const panel = qs("[data-chat-panel]", supportChat);
    const launcher = qs("[data-chat-toggle]", supportChat);
    const closeButton = qs("[data-chat-close]", supportChat);
    const externalOpeners = qsa("[data-chat-open]");
    const form = qs("[data-chat-form]", supportChat);
    const message = qs("[data-chat-message]", supportChat);
    let lastFocused = null;
    let hideTimer;

    const updateExpandedState = (open) => {
      launcher?.setAttribute("aria-expanded", String(open));
      externalOpeners.forEach((button) => button.setAttribute("aria-expanded", String(open)));
    };

    const openChat = (trigger) => {
      if (!panel) return;
      window.clearTimeout(hideTimer);
      lastFocused = trigger || document.activeElement;
      panel.style.removeProperty("display");
      panel.hidden = false;
      panel.inert = false;
      panel.setAttribute("aria-hidden", "false");
      updateExpandedState(true);
      window.requestAnimationFrame(() => {
        panel.classList.add("is-open");
        closeButton?.focus({ preventScroll: true });
      });
    };

    const closeChat = (restoreFocus = false) => {
      if (!panel || panel.hidden) return;
      panel.classList.remove("is-open");
      panel.inert = true;
      panel.setAttribute("aria-hidden", "true");
      updateExpandedState(false);
      hideTimer = window.setTimeout(() => {
        if (!panel.classList.contains("is-open")) {
          panel.hidden = true;
          panel.style.display = "none";
        }
      }, 200);
      if (restoreFocus && lastFocused instanceof HTMLElement) lastFocused.focus({ preventScroll: true });
    };

    launcher?.addEventListener("click", () => {
      if (launcher.getAttribute("aria-expanded") === "true") closeChat(true);
      else openChat(launcher);
    });
    externalOpeners.forEach((button) => button.addEventListener("click", () => openChat(button)));
    closeButton?.addEventListener("click", () => closeChat(true));

    qsa("[data-chat-faq]", supportChat).forEach((button) => {
      button.addEventListener("click", () => {
        const answer = qs(`#${CSS.escape(button.getAttribute("aria-controls"))}`, supportChat);
        const shouldOpen = button.getAttribute("aria-expanded") !== "true";
        qsa("[data-chat-faq]", supportChat).forEach((otherButton) => {
          if (otherButton === button) return;
          otherButton.setAttribute("aria-expanded", "false");
          const otherAnswer = qs(`#${CSS.escape(otherButton.getAttribute("aria-controls"))}`, supportChat);
          if (otherAnswer) otherAnswer.hidden = true;
        });
        button.setAttribute("aria-expanded", String(shouldOpen));
        if (answer) answer.hidden = !shouldOpen;
      });
    });

    form?.addEventListener("submit", (event) => {
      const fallbackMessage = "Hello Emb Chronicles, I'd like to make an enquiry.";
      const outgoingMessage = message?.value.trim() || fallbackMessage;
      if (message && !message.value.trim()) message.value = outgoingMessage;
      try {
        const destination = new URL(supportChat.dataset.whatsappUrl || form.action, window.location.href);
        destination.searchParams.set("text", outgoingMessage);
        event.preventDefault();
        window.open(destination.toString(), "_blank", "noopener,noreferrer");
      } catch (_) {
        // Keep the form's standard GET submission as a no-JavaScript-compatible fallback.
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && panel && !panel.hidden) closeChat(true);
    });
    document.addEventListener("click", (event) => {
      if (!panel || panel.hidden || supportChat.contains(event.target) || event.target.closest("[data-chat-open]")) return;
      closeChat(false);
    });
  }

  qsa("[data-flash-close]").forEach((button) => button.addEventListener("click", () => button.closest("[data-flash]").remove()));
  qsa("[data-password-toggle]").forEach((button) => button.addEventListener("click", () => {
    const input = button.parentElement.querySelector("input");
    input.type = input.type === "password" ? "text" : "password";
    button.textContent = input.type === "password" ? "Show" : "Hide";
  }));

  qsa("[data-gallery-uploader]").forEach((uploader) => {
    const input = qs("[data-gallery-input]", uploader);
    const altList = qs("[data-gallery-alt-list]", uploader);
    if (!input || !altList) return;
    input.addEventListener("change", () => {
      altList.replaceChildren();
      Array.from(input.files || []).forEach((file, index) => {
        const field = document.createElement("label");
        field.className = "form-field rounded-xl border border-line bg-ivory p-4";
        const title = document.createElement("span");
        title.className = "block truncate text-sm font-bold text-wine";
        title.textContent = `${index + 1}. ${file.name}`;
        const alt = document.createElement("input");
        alt.className = "form-control mt-2";
        alt.name = "gallery_alt[]";
        alt.maxLength = 255;
        alt.required = true;
        alt.placeholder = "Describe what is shown in this image";
        field.append(title, alt);
        altList.append(field);
      });
    });
  });

  const appointmentTypeOptions = qsa("[data-appointment-type-option]");
  if (appointmentTypeOptions.length) {
    const priceOutput = qs("[data-appointment-price]");
    const paymentNote = qs("[data-appointment-payment-note]");
    const submitButton = qs("[data-appointment-submit]");
    const paymentsEnabled = submitButton?.dataset.paymentsEnabled === "1";
    const updateAppointmentPrice = () => {
      const selected = appointmentTypeOptions.find((option) => option.checked);
      if (!selected) {
        if (priceOutput) priceOutput.textContent = "Choose a session";
        if (paymentNote) paymentNote.textContent = "Select an appointment type to see its fee and payment step.";
        if (submitButton) submitButton.textContent = "Choose a session to continue";
        return;
      }
      const summary = qs("[data-session-summary]");
      if (summary) summary.textContent = selected.dataset.name;
      const price = Number(selected.dataset.price || 0);
      const priceLabel = selected.dataset.priceLabel || "No fee";
      if (priceOutput) priceOutput.textContent = priceLabel;
      if (paymentNote) {
        paymentNote.textContent = price > 0
          ? (paymentsEnabled ? "Your request continues to secure Paystack checkout." : "The team will confirm payment arrangements with you.")
          : "No online payment is required for this option.";
      }
      if (submitButton) submitButton.textContent = price > 0 && paymentsEnabled
        ? `Continue to secure payment — ${priceLabel}`
        : "Request this session";
    };
    appointmentTypeOptions.forEach((option) => option.addEventListener("change", updateAppointmentPrice));
    updateAppointmentPrice();
  }

  const appointmentAvailability = qs("[data-appointment-availability]");
  if (appointmentAvailability) {
    const dateInput = qs('[name="preferred_date"]', appointmentAvailability);
    const slotSelect = qs('[name="availability_slot_id"]', appointmentAvailability);
    const message = qs("[data-availability-message]", appointmentAvailability);
    let slots = [];
    let blockedDates = [];
    let bookings = {};
    try { slots = JSON.parse(appointmentAvailability.dataset.slots || "[]"); } catch (_) {}
    try { blockedDates = JSON.parse(appointmentAvailability.dataset.blockedDates || "[]"); } catch (_) {}
    try { bookings = JSON.parse(appointmentAvailability.dataset.bookings || "{}"); } catch (_) {}
    const dailyLimit = Number(appointmentAvailability.dataset.dailyLimit || 1);
    const oldSlot = String(appointmentAvailability.dataset.oldSlot || "");

    const formatSlotTime = (time) => {
      const [hour, minute] = String(time).split(":").map(Number);
      return new Intl.DateTimeFormat(undefined, { hour: "numeric", minute: "2-digit" })
        .format(new Date(2000, 0, 1, hour, minute));
    };
    const calendar = qs("[data-calendar]", appointmentAvailability);
    const days = qs("[data-days]", calendar);
    const times = qs("[data-time-options]", calendar);
    const when = qs("[data-booking-when]");
    const asDate = value => new Date(value + "T12:00:00");
    const iso = date => [date.getFullYear(), String(date.getMonth()+1).padStart(2,"0"), String(date.getDate()).padStart(2,"0")].join("-");
    const monthOf = value => value.slice(0,7) + "-01";
    let month = monthOf(dateInput.value || dateInput.min);
    // Compare local clinic times, regardless of the visitor's own time zone.
    const earliest = appointmentAvailability.dataset.minimumTimestamp.slice(0,19);
    const openings = date => {
      if (!date || date < dateInput.min || date > dateInput.max || blockedDates.includes(date)) return [];
      const booked = bookings[date] || {};
      if (Number(booked.total || 0) >= dailyLimit) return [];
      const weekday = asDate(date).getDay() || 7;
      return slots.filter(slot => Number(slot.weekday) === weekday
        && date + "T" + slot.start_time >= earliest
        && Number(booked.slots?.[String(slot.id)] || 0) < Number(slot.capacity));
    };
    const adjacent = delta => {
      const date = asDate(month);
      date.setMonth(date.getMonth()+delta);
      return iso(date);
    };
    const drawMonth = () => {
      const start = asDate(month);
      qs("[data-calendar-month]", calendar).textContent = start.toLocaleDateString("en-GB", {month:"long",year:"numeric"});
      qs("[data-month-prev]", calendar).disabled = month <= monthOf(dateInput.min);
      qs("[data-month-next]", calendar).disabled = month >= monthOf(dateInput.max);
      days.replaceChildren();
      for (const label of ["Mo","Tu","We","Th","Fr","Sa","Su"]) {
        const el = document.createElement("span");
        el.textContent = label;
        days.append(el);
      }
      const d = asDate(month);
      while (d.getMonth() === start.getMonth()) {
        const key = iso(d);
        const day = document.createElement("button");
        day.type = "button";
        day.textContent = d.getDate();
        if (d.getDate() === 1) day.style.gridColumnStart = d.getDay() || 7;
        day.disabled = !openings(key).length;
        day.setAttribute("aria-label", d.toLocaleDateString("en-GB", {dateStyle:"full"}));
        day.setAttribute("aria-pressed",String(key === dateInput.value));
        day.addEventListener("click", () => {
          dateInput.value = key;
          dateInput.dispatchEvent(new Event("change",{bubbles:true}));
          qs('[aria-pressed="true"]', days)?.focus({preventScroll:true});
        });
        days.append(day);
        d.setDate(d.getDate()+1);
      }
    };
    const showTime = () => {
      const label = qs("[data-selected-day]", calendar).textContent;
      if (when) when.textContent = slotSelect.value ? label + " · " + slotSelect.selectedOptions[0].text : label;
      qsa("button",times).forEach(button=>button.setAttribute("aria-pressed",String(button.value === slotSelect.value)));
    };
    const updateSlots = () => {
      const date = dateInput.value;
      const available = openings(date);
      const last = slotSelect.value;
      slotSelect.replaceChildren(new Option("Choose a time", ""));
      times.replaceChildren();
      for (const slot of available) {
        const label = formatSlotTime(slot.start_time) + " · " + slot.duration_minutes + " minutes";
        const option = new Option(label, String(slot.id));
        option.selected = option.value === last;
        slotSelect.append(option);
        const button = document.createElement("button");
        button.type = "button";
        button.textContent = label;
        button.value = option.value;
        button.addEventListener("click", () => {
          slotSelect.value = option.value;
          slotSelect.dispatchEvent(new Event("change",{bubbles:true}));
        });
        times.append(button);
      }
      slotSelect.disabled = !available.length;
      dateInput.setCustomValidity(date && !available.length ? "Choose a date with available times." : "");
      message.textContent = !date ? "Select a date to view available times." : !available.length
        ? "This date is unavailable. Please choose another date." : available.length + " available.";
      if (date && date >= dateInput.min && date <= dateInput.max) month = monthOf(date);
      qs("[data-selected-day]", calendar).textContent = date ? asDate(date).toLocaleDateString("en-GB", {dateStyle:"full"}) : "Choose a date";
      drawMonth();
      showTime();
    };
    for (const [selector, delta] of [["[data-month-prev]",-1],["[data-month-next]",1]]) {
      qs(selector,calendar).addEventListener("click", () => { month = adjacent(delta); drawMonth(); });
    }
    dateInput.addEventListener("change", () => {
      updateSlots();
      showProblem(dateInput, "");
    });
    slotSelect.addEventListener("change", showTime);
    updateSlots();
    if (oldSlot && openings(dateInput.value).some(s=>String(s.id)===oldSlot)) {
      slotSelect.value = oldSlot;
      showTime();
    }
    calendar.hidden = false;
    qs("[data-date-fields]", appointmentAvailability).hidden = true;
  }

  document.addEventListener("click", (event) => {
    const trigger = event.target.closest("[data-confirm]");
    if (trigger && !window.confirm(trigger.dataset.confirm)) event.preventDefault();
  });

  qsa("[data-unsaved-form]").forEach((form) => {
    let dirty = false;
    form.addEventListener("input", () => { dirty = true; });
    form.addEventListener("submit", () => { dirty = false; });
    window.addEventListener("beforeunload", (event) => {
      if (!dirty) return;
      event.preventDefault();
      event.returnValue = "";
    });
  });

  qsa("[data-rich-toolbar]").forEach((toolbar) => {
    const textarea = toolbar.parentElement.querySelector("[data-rich-text]");
    if (!textarea) return;
    qsa("[data-tag]", toolbar).forEach((button) => button.addEventListener("click", () => {
      const tag = button.dataset.tag;
      const start = textarea.selectionStart;
      const end = textarea.selectionEnd;
      const selected = textarea.value.slice(start, end) || (tag === "ul" ? "<li>List item</li>" : "Text");
      const open = `<${tag}>`;
      const close = `</${tag}>`;
      textarea.setRangeText(`${open}${selected}${close}`, start, end, "select");
      textarea.dispatchEvent(new Event("input", { bubbles: true }));
      textarea.focus();
    }));
  });

  qsa("[data-export-table]").forEach((button) => button.addEventListener("click", () => {
    const table = qs(button.dataset.exportTable);
    if (!table) return;
    const rows = qsa("tr", table).map((row) => qsa("th,td", row).map((cell) => `"${cell.innerText.trim().replaceAll('"', '""')}"`).join(","));
    const blob = new Blob([rows.join("\n")], { type: "text/csv;charset=utf-8" });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = `emb-export-${new Date().toISOString().slice(0, 10)}.csv`;
    link.click();
    URL.revokeObjectURL(link.href);
  }));

  qsa("[data-grant-builder]").forEach((builder) => {
    const list = qs("[data-grant-field-list]", builder);
    const data = qs("[data-grant-fields-data]", builder);
    const output = qs("[data-grant-fields-json]", builder);
    if (!list || !data || !output) return;

    let rowCount = 0;
    const createFieldRow = (field = {}) => {
      const row = document.createElement("article");
      row.className = "grant-builder-field";
      row.dataset.validation = JSON.stringify(field.validation || {});
      row.innerHTML = `
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
          <strong class="text-sm text-wine" data-field-summary>Application field</strong>
          <div class="flex items-center gap-2">
            <button class="rounded-lg border border-line px-2.5 py-1.5 text-xs font-bold text-muted hover:text-wine" type="button" data-field-up aria-label="Move field up">↑</button>
            <button class="rounded-lg border border-line px-2.5 py-1.5 text-xs font-bold text-muted hover:text-wine" type="button" data-field-down aria-label="Move field down">↓</button>
            <button class="rounded-lg px-2.5 py-1.5 text-xs font-bold text-red-700" type="button" data-field-remove>Remove</button>
          </div>
        </div>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
          <div class="form-field"><label>Section title</label><input class="form-control" data-field-property="section_title" placeholder="Applicant details" required></div>
          <div class="form-field"><label>Section key</label><input class="form-control" data-field-property="section_key" placeholder="applicant"></div>
          <div class="form-field"><label>Field label</label><input class="form-control" data-field-property="label" placeholder="First name" required></div>
          <div class="form-field"><label>Field key</label><input class="form-control" data-field-property="field_key" placeholder="first_name" required></div>
          <div class="form-field"><label>Field type</label><select class="form-control" data-field-property="field_type">
            <option value="text">Short text</option><option value="email">Email</option><option value="tel">Phone</option>
            <option value="number">Number</option><option value="textarea">Long text</option><option value="select">Dropdown</option>
            <option value="radio">Multiple choice</option><option value="file">Document upload</option><option value="checkbox">Checkbox</option>
          </select></div>
          <div class="form-field"><label>Width</label><select class="form-control" data-field-property="width"><option value="full">Full width</option><option value="half">Half width</option><option value="third">One third</option></select></div>
          <div class="form-field"><label>Placeholder</label><input class="form-control" data-field-property="placeholder"></div>
          <div class="form-field"><label>Help text</label><input class="form-control" data-field-property="help_text"></div>
          <div class="form-field md:col-span-2" data-options-wrap><label>Choices</label><textarea class="form-control min-h-24" data-field-property="options" placeholder="One choice per line"></textarea><p class="field-help">Used only for dropdown and multiple-choice fields.</p></div>
          <label class="consent-row md:col-span-2"><input type="checkbox" data-field-property="is_required"><span>Required field</span></label>
        </div>`;
      qsa(".form-field", row).forEach((wrap) => {
        const control = qs("input,select,textarea", wrap);
        control.id = `grant-row-${rowCount}-${control.dataset.fieldProperty}`;
        qs("label", wrap).htmlFor = control.id;
      });
      rowCount += 1;
      ["section_title", "section_key", "label", "field_key", "field_type", "width", "placeholder", "help_text", "options"].forEach((property) => {
        const input = qs(`[data-field-property="${property}"]`, row);
        if (input) input.value = field[property] ?? (property === "width" ? "full" : property === "field_type" ? "text" : "");
      });
      qs('[data-field-property="is_required"]', row).checked = Boolean(field.is_required);
      const updateSummary = () => {
        qs("[data-field-summary]", row).textContent = qs('[data-field-property="label"]', row).value || "Application field";
      };
      row.addEventListener("input", updateSummary);
      qs("[data-field-remove]", row).addEventListener("click", () => row.remove());
      qs("[data-field-up]", row).addEventListener("click", () => {
        if (row.previousElementSibling) list.insertBefore(row, row.previousElementSibling);
      });
      qs("[data-field-down]", row).addEventListener("click", () => {
        if (row.nextElementSibling) list.insertBefore(row.nextElementSibling, row);
      });
      updateSummary();
      return row;
    };

    let initialFields = [];
    try { initialFields = JSON.parse(data.textContent || "[]"); } catch (_) {}
    initialFields.forEach((field) => list.append(createFieldRow(field)));
    if (!initialFields.length) list.append(createFieldRow({ is_required: true }));
    qs("[data-grant-add-field]", builder)?.addEventListener("click", () => {
      const previous = list.lastElementChild;
      const sectionTitle = previous ? qs('[data-field-property="section_title"]', previous)?.value : "";
      const sectionKey = previous ? qs('[data-field-property="section_key"]', previous)?.value : "";
      const row = createFieldRow({ section_title: sectionTitle, section_key: sectionKey });
      list.append(row);
      row.scrollIntoView({ behavior: "smooth", block: "center" });
    });
    builder.addEventListener("submit", () => {
      output.value = JSON.stringify(qsa(".grant-builder-field", list).map((row) => {
        const field = {};
        qsa("[data-field-property]", row).forEach((input) => {
          field[input.dataset.fieldProperty] = input.type === "checkbox" ? input.checked : input.value;
        });
        try { field.validation = JSON.parse(row.dataset.validation || "{}"); } catch (_) { field.validation = {}; }
        return field;
      }));
    });
  });

  const grantApplication = qs("[data-grant-application]");
  if (grantApplication) {
    const grantStorageKey = grantApplication.dataset.storageKey;
    if (grantStorageKey && new URLSearchParams(window.location.search).has("sent")) {
      try {
        window.localStorage.removeItem(grantStorageKey);
      } catch {
        // The confirmation page also works when storage is blocked.
      }
    }
    const welcome = qs("[data-grant-welcome]", grantApplication);
    const formView = qs("[data-grant-form-view]", grantApplication);
    const form = qs("[data-grant-form]", grantApplication);
    if (welcome && formView && form) {
      const panels = qsa("[data-grant-step]", form);
      const navButtons = qsa("[data-grant-nav]", formView);
      const stepCounts = qsa("[data-grant-step-count]", formView);
      const storageKey = grantStorageKey;
      let currentStep = 1;
      let highestStep = 1;

      const persist = () => {
        if (!storageKey) return;
        const values = {};
        new FormData(form).forEach((value, key) => {
          if (typeof value === "string" && !["_csrf", "website", "accuracy", "consent"].includes(key)) values[key] = value;
        });
        try {
          window.localStorage.setItem(storageKey, JSON.stringify({ values, currentStep, highestStep }));
        } catch {
          qsa("[data-grant-save]", grantApplication).forEach(button => { button.hidden = true; });
        }
      };

      const restore = () => {
        if (!storageKey) return;
        try {
          const saved = JSON.parse(window.localStorage.getItem(storageKey) || "null");
          if (!saved?.values) return;
          Object.entries(saved.values).forEach(([name, value]) => {
            qsa(`[name="${CSS.escape(name)}"]`, form).forEach((field) => {
              if (field.type === "radio" || field.type === "checkbox") field.checked = field.value === value;
              else if (field.type !== "file") field.value = value;
            });
          });
          currentStep = Math.max(1, Math.min(panels.length, Number(saved.currentStep) || 1));
          highestStep = Math.max(currentStep, Math.min(panels.length, Number(saved.highestStep) || 1));
        } catch (_) {}
      };

      const renderReview = () => {
        const review = qs("[data-grant-review]", form);
        if (!review) return;
        review.replaceChildren();
        panels.slice(0, -1).forEach((panel, index) => {
          const article = document.createElement("article");
          article.className = "rounded-[24px] border border-line bg-white p-6 shadow-soft";
          const headingRow = document.createElement("div");
          headingRow.className = "flex items-start justify-between gap-4";
          const heading = document.createElement("h3");
          heading.className = "font-display text-2xl text-wine";
          heading.textContent = qs("h2", panel)?.textContent || `Section ${index + 1}`;
          const edit = document.createElement("button");
          edit.type = "button";
          edit.className = "text-sm font-bold text-berry";
          edit.textContent = "Edit";
          edit.addEventListener("click", () => showStep(index + 1));
          headingRow.append(heading, edit);
          const list = document.createElement("dl");
          list.className = "mt-5 grid gap-4 text-sm sm:grid-cols-2";
          qsa("[data-grant-field]", panel).forEach((wrapper) => {
            const input = qs("input,select,textarea", wrapper);
            if (!input) return;
            let value = "";
            if (input.type === "radio") value = qs(`input[name="${CSS.escape(input.name)}"]:checked`, wrapper)?.value || "";
            else if (input.type === "file") value = input.files?.[0]?.name || "No file selected";
            else if (input.type === "checkbox") value = input.checked ? "Yes" : "No";
            else value = input.value;
            const item = document.createElement("div");
            const term = document.createElement("dt");
            term.className = "text-xs font-bold text-wine";
            term.textContent = wrapper.dataset.label || input.name;
            const detail = document.createElement("dd");
            detail.className = "mt-1 break-words whitespace-pre-wrap leading-6 text-muted";
            detail.textContent = value || "Not provided";
            item.append(term, detail);
            list.append(item);
          });
          article.append(headingRow, list);
          review.append(article);
        });
      };

      const showStep = (step) => {
        currentStep = Math.max(1, Math.min(panels.length, Number(step)));
        highestStep = Math.max(highestStep, currentStep);
        panels.forEach((panel, index) => panel.classList.toggle("is-active", index + 1 === currentStep));
        navButtons.forEach((button) => {
          const number = Number(button.dataset.grantNav);
          button.classList.toggle("is-active", number === currentStep);
          button.classList.toggle("is-complete", number < currentStep);
          button.disabled = number > highestStep;
        });
        stepCounts.forEach((item) => { item.textContent = `Step ${currentStep} of ${panels.length}`; });
        if (currentStep === panels.length) renderReview();
        persist();
        window.scrollTo({ top: 0, behavior: "smooth" });
      };

      const validateStep = () => {
        const panel = panels[currentStep - 1];
        const problem = checkFields(qsa("input,select,textarea", panel));
        if (problem) focusField(problem);
        return !problem;
      };

      restore();
      qs("[data-grant-start]", welcome)?.addEventListener("click", () => {
        welcome.hidden = true;
        formView.hidden = false;
        showStep(currentStep);
      });
      qsa("[data-grant-next]", form).forEach((button) => button.addEventListener("click", () => {
        if (validateStep()) showStep(currentStep + 1);
      }));
      qsa("[data-grant-back]", form).forEach((button) => button.addEventListener("click", () => showStep(currentStep - 1)));
      navButtons.forEach((button) => button.addEventListener("click", () => {
        if (!button.disabled) showStep(button.dataset.grantNav);
      }));
      qsa("[data-grant-save]", grantApplication).forEach((button) => button.addEventListener("click", () => {
        persist();
        formView.hidden = true;
        welcome.hidden = false;
        window.scrollTo({ top: 0, behavior: "smooth" });
      }));
      form.addEventListener("input", recheck);
      form.addEventListener("change", recheck);
      form.addEventListener("input", persist);
      form.addEventListener("change", persist);
      form.addEventListener("submit", (event) => {
        const problem = checkFields([...form.elements]);
        if (problem) {
          event.preventDefault();
          const step = problem.closest("[data-grant-step]");
          if (step) showStep(step.dataset.grantStep);
          focusField(problem);
          return;
        }
        setBusy(form);
      });
      // Return straight to the first answer the server rejected.
      const rejected = qs('[aria-invalid="true"]', form);
      if (rejected) {
        welcome.hidden = true;
        formView.hidden = false;
        highestStep = panels.length;
        showStep(rejected.closest("[data-grant-step]").dataset.grantStep);
      } else showStep(currentStep);
    }
  }

  const rejectedField = qs('[data-checked-form] [aria-invalid="true"], [data-grant-form] [aria-invalid="true"]');
  if (rejectedField) focusField(rejectedField);

  // Keep the help button out of the way while someone reads down a narrow page.
  const launcher = qs("[data-chat-toggle]");
  if (launcher) {
    let lastY = window.scrollY;
    window.addEventListener("scroll", () => {
      const y = window.scrollY;
      if (Math.abs(y - lastY) < 12) return;
      launcher.classList.toggle("is-tucked", y > lastY && y > 120 && launcher.getAttribute("aria-expanded") !== "true");
      lastY = y;
    }, { passive: true });
  }

  // Admin → Branding: keep colour pickers, hex fields, and the preview in sync.
  const colorFields = qsa("[data-color-field]");
  const colorPreview = qs("[data-color-preview]");
  if (colorFields.length && colorPreview) {
    const normalizeHex = (value) => {
      const match = String(value).trim().match(/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i);
      if (!match) return null;
      const hex = match[1].length === 3 ? match[1].split("").map((c) => c + c).join("") : match[1];
      return `#${hex.toUpperCase()}`;
    };
    const currentColors = () => {
      const colors = {};
      colorFields.forEach((field) => {
        const text = qs("[data-color-text]", field);
        const key = text.name.replace("theme_color_", "");
        colors[key] = normalizeHex(text.value) || qs("[data-color-picker]", field).value;
      });
      return colors;
    };
    const renderPreview = () => {
      const c = currentColors();
      const set = (name, styles) => qsa(`[data-preview="${name}"]`, colorPreview).forEach((el) => Object.assign(el.style, styles));
      set("line", { borderColor: c.line });
      set("ivory", { backgroundColor: c.ivory });
      set("wine", { color: c.wine });
      set("ink", { color: c.ink });
      set("muted", { color: c.muted });
      set("berry", { backgroundColor: c.berry });
      set("blush", { backgroundColor: c.blush, color: c.wine });
      set("sage", { backgroundColor: c.sage });
      set("amber", { backgroundColor: c.amber, color: c.wine });
      set("footer", { backgroundColor: c.blush, color: c.wine });
    };
    colorFields.forEach((field) => {
      const picker = qs("[data-color-picker]", field);
      const text = qs("[data-color-text]", field);
      picker.addEventListener("input", () => {
        text.value = picker.value.toUpperCase();
        renderPreview();
      });
      text.addEventListener("input", () => {
        const hex = normalizeHex(text.value);
        if (hex) picker.value = hex.toLowerCase();
        renderPreview();
      });
    });
    renderPreview();
  }
})();
