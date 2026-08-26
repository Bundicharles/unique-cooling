// Admin panel JavaScript
document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // Mobile sidebar toggle
  var sidebar = document.querySelector('.admin-sidebar');
  var menuToggle = document.querySelector('.mobile-menu-toggle');
  if (menuToggle && sidebar) {
    menuToggle.addEventListener('click', function() {
      sidebar.classList.toggle('open');
    });
  }

  // Close sidebar when clicking outside on mobile
  document.addEventListener('click', function(e) {
    if (sidebar && sidebar.classList.contains('open') && menuToggle) {
      if (!sidebar.contains(e.target) && e.target !== menuToggle) {
        sidebar.classList.remove('open');
      }
    }
  });

  // File upload preview
  var fileInputs = document.querySelectorAll('input[type="file"]');
  fileInputs.forEach(function(input) {
    input.addEventListener('change', function(e) {
      var file = e.target.files[0];
      if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
          console.log('File selected: ' + file.name);
        };
        reader.readAsDataURL(file);
      }
    });
  });

  // Confirm delete
  var deleteLinks = document.querySelectorAll('a[href*="delete=1"]');
  deleteLinks.forEach(function(link) {
    link.addEventListener('click', function(e) {
      if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
        e.preventDefault();
      }
    });
  });

  // Auto-close alerts after 5 seconds
  var alerts = document.querySelectorAll('.alert');
  alerts.forEach(function(alert) {
    setTimeout(function() {
      alert.style.opacity = '0';
      setTimeout(function() { alert.remove(); }, 300);
    }, 5000);
  });

  // Tabbed settings forms (if needed)
  var tabLinks = document.querySelectorAll('.tab-link');
  tabLinks.forEach(function(link) {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      var tabId = this.getAttribute('href').substring(1);
      document.querySelectorAll('.tab-content').forEach(function(tab) {
        tab.classList.toggle('active', tab.id === tabId);
      });
      document.querySelectorAll('.tab-link').forEach(function(l) {
        l.classList.toggle('active', l === link);
      });
    });
  });

  // Auto-save settings (optional)
  var settingInputs = document.querySelectorAll('input[name^="settings["], textarea[name^="settings["]');
  var saveTimeout;
  settingInputs.forEach(function(input) {
    input.addEventListener('input', function() {
      clearTimeout(saveTimeout);
      // Don't auto-save, let user click the save button
    });
  });

});
