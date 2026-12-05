document.addEventListener("DOMContentLoaded", function () {
    const popup = document.getElementById("exit-intent-popup");
    const closeButton = document.getElementById("close-exit-popup");
    const ctaButton = document.getElementById("exit-popup-cta");
    const openWizardButton = document.querySelector(".abrir-modal-consultoria");

    if (!popup || !closeButton || !ctaButton) {
        return;
    }

    try {
        if (sessionStorage.getItem("exitIntentShown")) {
            return;
        }
        sessionStorage.setItem("exitIntentShown", "true");
    } catch {
        // A landing também funciona quando o navegador bloqueia o armazenamento.
    }

    const focoAnterior = document.activeElement;
    function closePopup(restoreFocus = true) {
        popup.classList.remove("is-visible");
        popup.setAttribute("aria-hidden", "true");
        popup.inert = true;
        if (restoreFocus) {
            const target = focoAnterior === document.body ? openWizardButton : focoAnterior;
            target?.focus();
        }
    }

    closeButton.addEventListener("click", () => closePopup());
    ctaButton.addEventListener("click", function () {
        closePopup(!openWizardButton);
        openWizardButton?.click();
    });
    popup.addEventListener("click", function (event) {
        if (event.target === popup) {
            closePopup();
        }
    });
    popup.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            event.preventDefault();
            closePopup();
        }
        if (event.key === "Tab" &&
            (event.shiftKey ? document.activeElement === closeButton : document.activeElement === ctaButton)) {
            event.preventDefault();
            (event.shiftKey ? ctaButton : closeButton).focus();
        }
    });

    popup.classList.add("is-visible");
    popup.setAttribute("aria-hidden", "false");
    popup.inert = false;
    closeButton.focus();
});
