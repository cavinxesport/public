// assets/js/cavinx-dashboard.js
document.addEventListener("DOMContentLoaded", () => {

  // =========================
  // 1) Avatar preview
  // =========================
  (() => {
    const input = document.getElementById("cavinxAvatarInput");
    const img = document.getElementById("cavinxAvatarPreview");
    const sidebarAvatar = document.getElementById("cavinxSidebarAvatarPreview");
    const hint = document.getElementById("cavinxAvatarHint");

    if (!input || !img) return;

    let lastUrl = null;

    input.addEventListener("change", () => {
      const file = input.files && input.files[0];
      if (!file) return;

      if (!file.type || !file.type.startsWith("image/")) return;

      // cleanup old blob url
      if (lastUrl) URL.revokeObjectURL(lastUrl);

      lastUrl = URL.createObjectURL(file);
      img.src = lastUrl;
      if (sidebarAvatar) sidebarAvatar.src = lastUrl;

      if (hint) hint.style.display = "block";
    });
  })();

  // =========================
  // 2) Banner preview
  // =========================
  (() => {
    const input = document.getElementById("cavinxBannerInput");
    const hint = document.getElementById("cavinxBannerHint");
    const placeholder = document.getElementById("cavinxBannerPlaceholder");
    const sidebarPlaceholder = document.getElementById("cavinxSidebarBannerPlaceholder");
    const sidebarWrap = document.querySelector(".cavinx-dashboard__sidebarBanner");
    const profileSurface = document.querySelector(".cavinx-profileSurface");

    if (!input) return;

    let lastUrl = null;

    input.addEventListener("change", () => {
      const file = input.files && input.files[0];
      if (!file) return;

      if (!file.type || !file.type.startsWith("image/")) return;

      if (lastUrl) URL.revokeObjectURL(lastUrl);
      lastUrl = URL.createObjectURL(file);

      // If preview img exists -> update it, else create it
      let preview = document.getElementById("cavinxBannerPreview");
      if (!preview) {
        preview = document.createElement("img");
        preview.id = "cavinxBannerPreview";
        preview.className = "cavinx-profileHero__bannerImg";
        preview.alt = "";

        const wrap = document.querySelector(".cavinx-profileHero__banner");
        if (wrap) wrap.prepend(preview);
      }

      if (preview) preview.src = lastUrl;
      let sidebarPreview = document.getElementById("cavinxSidebarBannerPreview");
      if (!sidebarPreview && sidebarWrap) {
        sidebarPreview = document.createElement("img");
        sidebarPreview.id = "cavinxSidebarBannerPreview";
        sidebarPreview.className = "cavinx-dashboard__sidebarBannerImg";
        sidebarPreview.alt = "";
        sidebarWrap.prepend(sidebarPreview);
      }
      if (sidebarPreview) sidebarPreview.src = lastUrl;
      if (sidebarPlaceholder) sidebarPlaceholder.style.display = "none";
      if (profileSurface) {
        profileSurface.style.setProperty("--cavinx-profile-surface-bg", `url("${lastUrl}")`);
        profileSurface.classList.add("cavinx-profileSurface--hasBannerBg");
      }
      if (placeholder) placeholder.style.display = "none";
      if (hint) hint.style.display = "block";
    });
  })();

  // =========================
  // 3) Bio toggle (view/edit)
  // =========================
  document.addEventListener("click", (e) => {
    const wrap = e.target.closest(".cavinx-bio");
    if (!wrap) return;

    const view = wrap.querySelector("[data-cavinx-bio-view]");
    const edit = wrap.querySelector("[data-cavinx-bio-edit]");

    // Edit
    if (e.target.closest("[data-cavinx-bio-toggle]")) {
      if (view) view.style.display = "none";
      if (edit) edit.style.display = "block";
      return;
    }

    // Cancel
    if (e.target.closest("[data-cavinx-bio-cancel]")) {
      if (edit) edit.style.display = "none";
      if (view) view.style.display = "block";
      return;
    }
  });

  // =========================
  // 4) Global profile actions
  // =========================
  (() => {
    const form = document.querySelector(".cavinx-profile__form");
    if (!form) return;

    const actions = form.querySelector("[data-cavinx-profile-actions]");
    const saveAllBtn = form.querySelector("[data-cavinx-profile-saveall]");
    const discardBtn = form.querySelector("[data-cavinx-profile-discard]");
    if (!actions || !saveAllBtn || !discardBtn) return;

    const valueSelector = "input:not([type='file']):not([type='submit']):not([type='button']):not([type='reset']), textarea, select";
    const fileInputs = Array.from(form.querySelectorAll("input[type='file']"));

    const snapshotValues = () => {
      return Array.from(form.querySelectorAll(valueSelector)).map((field) => ({
        name: field.name || "",
        type: field.type || field.tagName.toLowerCase(),
        value: field.type === "checkbox" || field.type === "radio" ? String(field.checked) : field.value
      }));
    };

    const initialSnapshot = JSON.stringify(snapshotValues());

    const hasPendingFiles = () => fileInputs.some((input) => input.files && input.files.length > 0);

    const hasChanges = () => JSON.stringify(snapshotValues()) !== initialSnapshot || hasPendingFiles();

    const syncActions = () => {
      const dirty = hasChanges();

      saveAllBtn.disabled = !dirty;
      saveAllBtn.classList.toggle("is-disabled", !dirty);

      if (dirty) {
        actions.style.display = "flex";
        requestAnimationFrame(() => actions.classList.add("is-visible"));
      } else {
        actions.classList.remove("is-visible");
        window.setTimeout(() => {
          if (!actions.classList.contains("is-visible")) actions.style.display = "none";
        }, 200);
      }
    };

    form.addEventListener("input", syncActions);
    form.addEventListener("change", syncActions);

    discardBtn.addEventListener("click", () => {
      window.location.reload();
    });

    form.addEventListener("submit", () => {
      actions.classList.remove("is-visible");
      actions.style.display = "none";
    });

    syncActions();
  })();

  // =========================
  // 5) Invoices filters (front-only)
  // =========================
  (() => {
    const section = document.getElementById("cavinxInvoiceSection");
    const dateFrom = document.getElementById("cavinxInvoiceDateFrom");
    const dateTo = document.getElementById("cavinxInvoiceDateTo");
    const search = document.getElementById("cavinxInvoiceSearch");
    const reset = document.getElementById("cavinxInvoiceReset");
    const rows = Array.from(document.querySelectorAll(".cavinx-invoiceRow"));

    if (!section || !dateFrom || !dateTo || !search || !reset || !rows.length) return;

    const applyFilters = () => {
      const sectionVal = section.value || "all";
      const fromVal = dateFrom.value || "";
      const toVal = dateTo.value || "";
      const searchVal = (search.value || "").trim().toLowerCase();

      rows.forEach((row) => {
        const rowSection = row.dataset.section || "";
        const rowDate = row.dataset.date || "";
        const rowPack = row.dataset.pack || "";

        const matchSection = sectionVal === "all" || rowSection === sectionVal;
        const matchFrom = !fromVal || (rowDate && rowDate >= fromVal);
        const matchTo = !toVal || (rowDate && rowDate <= toVal);
        const matchSearch = !searchVal || rowPack.includes(searchVal);

        row.style.display = (matchSection && matchFrom && matchTo && matchSearch) ? "" : "none";
      });
    };

    [section, dateFrom, dateTo, search].forEach((el) => {
      el.addEventListener("input", applyFilters);
      el.addEventListener("change", applyFilters);
    });

    reset.addEventListener("click", () => {
      section.value = "all";
      dateFrom.value = "";
      dateTo.value = "";
      search.value = "";
      applyFilters();
    });
  })();

  // =========================
  // 6) Stripe payment methods
  // =========================
  (() => {
    const mount = document.getElementById("cavinxStripeCardElement");
    const addBtn = document.getElementById("cavinxStripeAddMethod");
    const message = document.getElementById("cavinxStripeMessage");
    const setDefaultButtons = Array.from(document.querySelectorAll("[data-cavinx-method-set-default]"));
    const removeButtons = Array.from(document.querySelectorAll("[data-cavinx-method-remove]"));
    const cfg = window.cavinxStripe || null;

    if (!mount || !addBtn) return;

    const showMessage = (text, ok = false) => {
      if (!message) return;
      message.textContent = text;
      message.style.display = "block";
      message.style.color = ok ? "#47ff9a" : "#ff7f96";
    };

    const setLoading = (state) => {
      addBtn.disabled = !!state;
      addBtn.classList.toggle("is-disabled", !!state);
      addBtn.textContent = state ? "Saving..." : "Add payment method";
    };

    const ajaxPost = async (action, extra = {}) => {
      const body = new URLSearchParams({ action, nonce: cfg.nonce, ...extra });
      const res = await fetch(cfg.ajaxUrl, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
        body: body.toString()
      });
      return res.json();
    };

    const handleMethodAction = async (action, paymentMethodId, successMessage) => {
      if (!paymentMethodId) {
        showMessage("Missing payment method id.");
        return;
      }
      setLoading(true);
      try {
        const res = await ajaxPost(action, { payment_method_id: paymentMethodId });
        if (!res || !res.success) {
          throw new Error((res && res.data && res.data.message) ? res.data.message : "Action failed");
        }
        showMessage(successMessage, true);
        window.setTimeout(() => window.location.reload(), 500);
      } catch (err) {
        showMessage(err && err.message ? err.message : "Unable to update payment method");
      } finally {
        setLoading(false);
      }
    };

    if (!cfg || !cfg.enabled || !cfg.publishableKey || typeof window.Stripe !== "function") {
      mount.textContent = "Stripe is not configured yet.";
      addBtn.disabled = true;
      addBtn.classList.add("is-disabled");
      return;
    }

    let stripe;
    let elements;
    let setupClientSecret = "";

    const init = async () => {
      try {
        stripe = window.Stripe(cfg.publishableKey);
        const setupRes = await ajaxPost("cavinx_stripe_create_setup_intent");
        if (!setupRes || !setupRes.success || !setupRes.data || !setupRes.data.client_secret) {
          throw new Error((setupRes && setupRes.data && setupRes.data.message) ? setupRes.data.message : "Unable to initialize Stripe");
        }

        setupClientSecret = setupRes.data.client_secret;
        elements = stripe.elements({ clientSecret: setupClientSecret });
        const payment = elements.create("payment", { layout: "tabs" });
        mount.innerHTML = "";
        payment.mount("#cavinxStripeCardElement");
      } catch (err) {
        mount.textContent = "Unable to load secure payment form.";
        showMessage(err && err.message ? err.message : "Stripe initialization failed");
      }
    };

    addBtn.addEventListener("click", async () => {
      if (!stripe || !elements || !setupClientSecret) {
        showMessage("Stripe form is not ready yet.");
        return;
      }

      setLoading(true);
      try {
        const confirmed = await stripe.confirmSetup({
          elements,
          redirect: "if_required",
        });

        if (confirmed.error) {
          throw new Error(confirmed.error.message || "Payment method confirmation failed");
        }

        const paymentMethodId = confirmed.setupIntent && confirmed.setupIntent.payment_method ? String(confirmed.setupIntent.payment_method) : "";
        if (!paymentMethodId) throw new Error("No payment method returned by Stripe");

        const saveRes = await ajaxPost("cavinx_stripe_save_payment_method", {
          payment_method_id: paymentMethodId,
        });
        if (!saveRes || !saveRes.success) {
          throw new Error((saveRes && saveRes.data && saveRes.data.message) ? saveRes.data.message : "Unable to save payment method");
        }

        showMessage("Payment method saved.", true);
        window.setTimeout(() => window.location.reload(), 700);
      } catch (err) {
        showMessage(err && err.message ? err.message : "Unable to save payment method");
      } finally {
        setLoading(false);
      }
    });

    setDefaultButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        handleMethodAction("cavinx_stripe_set_default_payment_method", btn.dataset.methodId || "", "Default payment method updated.");
      });
    });

    removeButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        handleMethodAction("cavinx_stripe_remove_payment_method", btn.dataset.methodId || "", "Payment method removed.");
      });
    });

    init();
  })();

  // =========================
  // 7) Flash toast auto-hide
  // =========================
  (() => {
    const toast = document.querySelector(".cavinx-toast");
    if (!toast) return;

    window.setTimeout(() => {
      toast.classList.add("is-hiding");
      window.setTimeout(() => toast.remove(), 280);
    }, 2600);
  })();

});
