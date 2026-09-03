(function () {
    'use strict';

    function supportsDateInput() {
        var input = document.createElement('input');
        input.setAttribute('type', 'date');
        return input.type === 'date';
    }

    function isValidDate(value) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
            return false;
        }

        var parts = value.split('-').map(Number);
        var date = new Date(parts[0], parts[1] - 1, parts[2]);
        return date.getFullYear() === parts[0]
            && date.getMonth() === parts[1] - 1
            && date.getDate() === parts[2];
    }

    function initialiseDateInputs(root) {
        if (supportsDateInput()) {
            return;
        }

        var inputs = root.querySelectorAll('input[type="date"]');
        inputs.forEach(function (input) {
            input.type = 'text';
            input.inputMode = 'numeric';
            input.placeholder = 'YYYY-MM-DD';
            input.pattern = '\\d{4}-\\d{2}-\\d{2}';

            input.addEventListener('input', function () {
                input.setCustomValidity(
                    isValidDate(input.value) ? '' : 'Enter a valid date as YYYY-MM-DD.'
                );
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initialiseDateInputs(document);
        });
    } else {
        initialiseDateInputs();
    }

    if (window.MutationObserver) {
        new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType === 1) {
                        initialiseDateInputs(node);
                    }
                });
            });
        }).observe(document.documentElement, { childList: true, subtree: true });
    }
}());