document.addEventListener('DOMContentLoaded', function () {
  var form = document.querySelector('form');
  if (!form) return;

  // Use our own messages instead of the browser's default popups
  form.noValidate = true;

  var maxYear = new Date().getFullYear() + 1;

  var rules = {
    title: function (v) {
      if (v === '') return 'Title is required.';
      if (v.length > 200) return 'Title must be 200 characters or less.';
    },
    author: function (v) {
      if (v === '') return 'Author is required.';
      if (v.length > 150) return 'Author must be 150 characters or less.';
    },
    isbn: function (v) {
      if (v === '') return 'ISBN is required.';
      if (v.length > 20) return 'ISBN must be 20 characters or less.';
    },
    category_id: function (v) {
      if (v === '') return 'Please choose a category.';
    },
    year_published: function (v) {
      if (v === '') return; // optional
      if (!/^\d+$/.test(v)) return 'Year must be a valid number.';
      var y = parseInt(v, 10);
      if (y < 1000 || y > maxYear) {
        return 'Year must be between 1000 and ' + maxYear + '.';
      }
    },
    quantity: function (v) {
      if (v === '') return 'Quantity is required.';
      if (!/^\d+$/.test(v)) return 'Quantity must be 0 or greater.';
    }
  };

  function clearError(input) {
    input.classList.remove('invalid');
    var next = input.nextElementSibling;
    if (next && next.classList.contains('error')) next.remove();
  }

  function showError(input, message) {
    clearError(input);
    input.classList.add('invalid');
    var div = document.createElement('div');
    div.className = 'error';
    div.textContent = message;
    input.insertAdjacentElement('afterend', div);
  }

  function validateField(name) {
    var input = form.elements[name];
    if (!input) return true;
    var message = rules[name](input.value.trim());
    if (message) {
      showError(input, message);
      return false;
    }
    clearError(input);
    return true;
  }

  Object.keys(rules).forEach(function (name) {
    var input = form.elements[name];
    if (!input) return;
    input.addEventListener('blur', function () { validateField(name); });
    input.addEventListener('input', function () {
      if (input.classList.contains('invalid')) validateField(name);
    });
  });

  form.addEventListener('submit', function (e) {
    var firstInvalid = null;
    Object.keys(rules).forEach(function (name) {
      if (!validateField(name) && !firstInvalid) {
        firstInvalid = form.elements[name];
      }
    });
    if (firstInvalid) {
      e.preventDefault();
      firstInvalid.focus();
    }
  });
});