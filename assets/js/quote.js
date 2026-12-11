/* Contractor Quote Block Lite. Parsing and math mirror class-kqblite-calculator.php. */
(function () {
	'use strict';

	var MAX_VALUE = 1000000000;

	function parseNumber(raw, decimal) {
		if (typeof raw !== 'string' || raw.length > 24) return null;
		var s = raw
			.replace(/^[\s  ]+|[\s  ]+$/g, '')
			.replace(/([0-9])[   ](?=[0-9]{3}(?![0-9]))/g, '$1');
		if (!/^[0-9.,]+$/.test(s) || !/[0-9]/.test(s)) return null;

		var dots = s.split('.').length - 1;
		var commas = s.split(',').length - 1;

		if (dots && commas) {
			var dec = s.lastIndexOf('.') > s.lastIndexOf(',') ? '.' : ',';
			var group = dec === '.' ? ',' : '.';
			var mixed = new RegExp('^[0-9]{1,3}([' + group + '][0-9]{3})+[' + dec + '][0-9]*$');
			if (!mixed.test(s)) return null;
			s = s.split(group).join('').replace(dec, '.');
		} else if (dots || commas) {
			var sep = dots ? '.' : ',';
			if (dots + commas > 1) {
				if (!new RegExp('^[0-9]{1,3}([' + sep + '][0-9]{3})+$').test(s)) return null;
				s = s.split(sep).join('');
			} else if (sep !== decimal && new RegExp('^[1-9][0-9]{0,2}[' + sep + '][0-9]{3}$').test(s)) {
				s = s.replace(sep, '');
			} else {
				s = s.replace(sep, '.');
			}
		}

		var value = Number(s);
		return isFinite(value) && value <= MAX_VALUE ? value : null;
	}

	function estimate(qty, rate, minFee, multiplier, spread) {
		var ok = [qty, rate, minFee, multiplier, spread].every(function (n) {
			return typeof n === 'number' && isFinite(n) && n >= 0;
		});
		if (!ok) return null;
		qty = Math.round(qty * 100) / 100;
		rate = Math.round(rate * 100) / 100;
		if (qty <= 0) return null;
		var floor = Math.round(minFee * 100);
		var total = Math.round(Math.max(Math.round(qty * rate * 100), floor) * multiplier);
		var low = Math.max(Math.round(floor * multiplier), Math.round((total * (100 - spread)) / 100));
		var high = Math.max(low, Math.round((total * (100 + spread)) / 100));
		if (!isFinite(high) || high / 100 > 1e12) return null;
		return { low: Math.round(low / 100), high: Math.round(high / 100) };
	}

	function formatRange(range, currency, decimal) {
		var group = decimal === ',' ? '.' : ',';
		var money = function (n) {
			return currency + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, group);
		};
		return range.low === range.high ? money(range.low) : money(range.low) + ' – ' + money(range.high);
	}

	if (typeof module !== 'undefined' && module.exports) {
		module.exports = { parseNumber: parseNumber, estimate: estimate, formatRange: formatRange };
		return;
	}

	function init(root) {
		var config;
		try {
			config = JSON.parse(root.getAttribute('data-kqblite'));
		} catch (e) {
			return;
		}
		var form = root.querySelector('form');
		var select = root.querySelector('select[name="service"]');
		var qtyInput = root.querySelector('input[name="qty"]');
		var price = root.querySelector('.kqblite__price');
		var hint = root.querySelector('.kqblite__hint');

		function update() {
			var service = config.services[select.value];
			var qty = parseNumber(qtyInput.value, config.decimal);
			var range = null;
			var problem = '';
			if (qty === null || qty <= 0) {
				problem = config.i18n.invalid;
			} else if (qty > service.max) {
				problem = config.i18n.tooBig;
			} else {
				range = estimate(qty, service.rate, config.minFee, 1, config.spread);
				if (!range) problem = config.i18n.invalid;
			}
			price.textContent = range ? formatRange(range, config.currency, config.decimal) : '—';
			hint.textContent = problem;
			qtyInput.setAttribute('aria-invalid', range ? 'false' : 'true');
		}

		select.addEventListener('change', function () {
			var service = config.services[select.value];
			root.querySelector('.kqblite__unit').textContent = '(' + service.unit + ')';
			qtyInput.value = String(service.qty).replace('.', config.decimal);
			update();
		});
		qtyInput.addEventListener('input', update);
		form.addEventListener('submit', function (event) {
			event.preventDefault();
		});

		update();
	}

	var start = function () {
		Array.prototype.forEach.call(document.querySelectorAll('.kqblite[data-kqblite]'), init);
	};
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', start);
	} else {
		start();
	}
})();
