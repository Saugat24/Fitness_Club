// Toggle account creation fields visibility
function toggleAccountFields() {
  const checkbox = document.getElementById("create_account");
  const container = document.getElementById("account_fields");
  const usernameInput = document.getElementById("username");
  const passwordInput = document.getElementById("password");

  if (checkbox && container && usernameInput && passwordInput) {
    if (checkbox.checked) {
      container.style.display = "block";
      usernameInput.required = true;
      passwordInput.required = true;
    } else {
      container.style.display = "none";
      usernameInput.required = false;
      passwordInput.required = false;
      usernameInput.value = "";
      passwordInput.value = "";
    }
  }
}

// Initialize AJAX autocomplete for search inputs
function initAutocomplete(inputId, resultsId) {
  const input = document.getElementById(inputId);
  const results = document.getElementById(resultsId);

  if (!input || !results) return;

  const wrapper = input.closest(".autocomplete-wrapper");

  input.addEventListener("input", function () {
    const query = this.value.trim();

    if (query.length < 2) {
      results.classList.remove("show");
      results.innerHTML = "";
      if (wrapper) wrapper.classList.add("collapsed");
      return;
    }

    // Fetch suggestions from server
    fetch("../ajax/search_autocomplete.php?query=" + encodeURIComponent(query))
      .then((response) => response.json())
      .then((data) => {
        if (data.success && data.results.length > 0) {
          results.innerHTML = "";
          data.results.forEach((item) => {
            const div = document.createElement("div");
            div.className = "autocomplete-item";
            div.textContent = item.name + " - " + item.email;
            div.addEventListener("click", function () {
              input.value = item.name;
              results.classList.remove("show");
              results.innerHTML = "";
              if (wrapper) wrapper.classList.add("collapsed");
              // Auto-submit the form
              const form = input.closest("form");
              if (form) form.submit();
            });
            results.appendChild(div);
          });
          results.classList.add("show");
          if (wrapper) wrapper.classList.remove("collapsed");
        } else {
          results.classList.remove("show");
          results.innerHTML = "";
          if (wrapper) wrapper.classList.add("collapsed");
        }
      })
      .catch((error) => {
        console.error("Error fetching autocomplete results:", error);
      });
  });

  // Close dropdown when clicking outside
  document.addEventListener("click", function (e) {
    if (e.target !== input) {
      results.classList.remove("show");
      if (wrapper) wrapper.classList.add("collapsed");
    }
  });
}

// Confirm delete action
function confirmDelete(message) {
  return confirm(message || "Are you sure you want to delete this record?");
}

// Initialize on page load
document.addEventListener("DOMContentLoaded", function () {
  // Dark mode toggle
  const themeToggle = document.getElementById("themeToggle");
  const savedTheme = localStorage.getItem("theme");

  if (savedTheme === "dark") {
    document.body.classList.add("dark-mode");
    if (themeToggle) themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
  }

  if (themeToggle) {
    themeToggle.addEventListener("click", function () {
      document.body.classList.toggle("dark-mode");
      const isDark = document.body.classList.contains("dark-mode");
      this.innerHTML = isDark
        ? '<i class="fas fa-sun"></i>'
        : '<i class="fas fa-moon"></i>';
      localStorage.setItem("theme", isDark ? "dark" : "light");
    });
  }

  initAutocomplete("search-input", "autocomplete-results");

  const createAccountCheckbox = document.getElementById("create_account");
  if (createAccountCheckbox) {
    createAccountCheckbox.addEventListener("change", toggleAccountFields);
    toggleAccountFields();
  }

  // Mobile navigation toggle
  const navToggle = document.getElementById("navToggle");
  const navMenu = document.getElementById("navMenu");

  if (navToggle && navMenu) {
    navToggle.addEventListener("click", function () {
      navMenu.classList.toggle("active");
      const icon = this.querySelector("i");
      icon.classList.toggle("fa-bars");
      icon.classList.toggle("fa-times");
    });

    // Close menu when clicking outside
    document.addEventListener("click", function (e) {
      if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
        navMenu.classList.remove("active");
        const icon = navToggle.querySelector("i");
        icon.classList.remove("fa-times");
        icon.classList.add("fa-bars");
      }
    });

    // Close menu when clicking a link
    navMenu.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", function () {
        navMenu.classList.remove("active");
        const icon = navToggle.querySelector("i");
        icon.classList.remove("fa-times");
        icon.classList.add("fa-bars");
      });
    });
  }
});
