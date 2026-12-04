/* AQUA MECH Site – product filters, sort and search */
(function () {
	'use strict';
	var grid = document.querySelector('.js-grid');
	if (!grid) { return; }
	var cards = Array.prototype.slice.call(grid.querySelectorAll('.product'));
	var count = document.querySelector('.js-count');
	var chipType = '';

	function apply() {
		var types = Array.prototype.slice.call(document.querySelectorAll('.js-type:checked')).map(function (i) { return i.value; });
		var hasTypeBoxes = document.querySelectorAll('.js-type').length > 0;
		var q = (document.querySelector('.js-search') || { value: '' }).value.toLowerCase().trim();
		var shown = 0;
		cards.forEach(function (c) {
			var t = c.getAttribute('data-type');
			var ok = (!hasTypeBoxes || types.indexOf(t) !== -1) && (!chipType || chipType === t) && (!q || c.getAttribute('data-name').indexOf(q) !== -1);
			c.hidden = !ok;
			if (ok) { shown++; }
		});
		if (count) { count.textContent = shown + (shown === 1 ? ' plant' : ' plants'); }
	}

	document.querySelectorAll('.js-type').forEach(function (i) { i.addEventListener('change', apply); });
	var search = document.querySelector('.js-search');
	if (search) { search.addEventListener('input', apply); }
	document.querySelectorAll('.js-chip').forEach(function (b) {
		b.addEventListener('click', function () {
			document.querySelectorAll('.js-chip').forEach(function (x) { x.classList.remove('is-on'); });
			b.classList.add('is-on');
			chipType = b.getAttribute('data-type');
			apply();
		});
	});
	var sort = document.querySelector('.js-sort');
	if (sort) {
		sort.addEventListener('change', function () {
			var v = sort.value;
			var list = cards.slice();
			if (v) {
				list.sort(function (a, b) {
					var pa = parseFloat(a.getAttribute('data-price')) || 0, pb = parseFloat(b.getAttribute('data-price')) || 0;
					if (!pa) { pa = v === 'low' ? Infinity : -1; }
					if (!pb) { pb = v === 'low' ? Infinity : -1; }
					return v === 'low' ? pa - pb : pb - pa;
				});
			}
			list.forEach(function (c) { grid.appendChild(c); });
		});
	}
})();
