// ============================================================
// assets/js/app.js
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
  // ── Sidebar toggle (mobile) ──────────────────────────────
  const sidebar = document.getElementById("sidebar");
  const toggle = document.getElementById("sidebarToggle");

  if (toggle && sidebar) {
    toggle.addEventListener("click", () => {
      sidebar.classList.toggle("open");
    });

    // Fechar ao clicar fora
    document.addEventListener("click", (e) => {
      if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
        sidebar.classList.remove("open");
      }
    });
  }

  // ── Auto-dismiss flash after 4s ──────────────────────────
  const flash = document.querySelector(".flash-alert");
  if (flash) {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(flash);
      bsAlert.close();
    }, 4000);
  }

  // ── Confirm delete ───────────────────────────────────────
  document.querySelectorAll("[data-confirm]").forEach((el) => {
    el.addEventListener("click", (e) => {
      const msg = el.dataset.confirm || "Confirma esta ação?";
      if (!confirm(msg)) e.preventDefault();
    });
  });

  // ── Submit form via confirm ──────────────────────────────
  document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      const msg = form.dataset.confirm || "Confirma esta ação?";
      if (!confirm(msg)) e.preventDefault();
    });
  });

  // ── Qty bars ─────────────────────────────────────────────
  document.querySelectorAll(".qty-bar-fill").forEach((bar) => {
    const pct = parseFloat(bar.dataset.pct) || 0;
    bar.style.width = Math.min(pct, 100) + "%";
    bar.style.background =
      pct <= 20 ? "#ef4444" : pct <= 50 ? "#f59e0b" : "#10b981";
  });
});
