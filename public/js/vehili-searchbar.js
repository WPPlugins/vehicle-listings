(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var parent = document.getElementById('parentCategories');
    var child = document.getElementById('childCategories');

    if (!parent || !child) {
      return;
    }

    var categories = {};
    try {
      categories = JSON.parse(parent.getAttribute('data-vehili-categories') || '{}');
    } catch (e) {
      categories = {};
    }

    var label = parent.getAttribute('data-vehili-modele-label') || '';

    parent.addEventListener('change', function () {
      var models = categories[this.value] || [];

      child.disabled = true;
      child.innerHTML = '';

      var empty = document.createElement('option');
      empty.value = '';
      empty.textContent = label;
      child.appendChild(empty);

      models.forEach(function (model) {
        var option = document.createElement('option');
        option.value = String(model.id);
        option.textContent = model.name;
        child.appendChild(option);
      });

      child.disabled = false;
    });
  });
})();
