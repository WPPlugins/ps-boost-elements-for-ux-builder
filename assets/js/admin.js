(function () {
	'use strict';

	var cards = function () {
		return document.querySelectorAll('.ps-uxb-admin__card:not(.is-unavailable):not(.is-locked)');
	};

	var syncCard = function (card) {
		var input = card.querySelector('input[type="checkbox"]');
		if (input) {
			card.classList.toggle('is-enabled', !input.disabled && input.checked);
		}
	};

	document.querySelectorAll('.ps-uxb-admin__switch input[type="checkbox"]').forEach(function (input) {
		input.addEventListener('change', function () {
			syncCard(input.closest('.ps-uxb-admin__card'));
		});
	});

	document.querySelectorAll('.ps-uxb-admin__bulk').forEach(function (button) {
		button.addEventListener('click', function () {
			var enabled = 'on' === button.getAttribute('data-ps-uxb-state');
			cards().forEach(function (card) {
				var input = card.querySelector('input[type="checkbox"]');
				if (input && !input.disabled) {
					input.checked = enabled;
					syncCard(card);
				}
			});
		});
	});
}());
