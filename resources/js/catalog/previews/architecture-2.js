(function () {
    'use strict';

    function formatRp(n) {
        if (n >= 1e9) {
            return 'Rp ' + (n / 1e9).toFixed(1).replace('.', ',') + ' Miliar';
        }
        if (n >= 1e6) {
            return 'Rp ' + (n / 1e6).toFixed(0) + ' Juta';
        }
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function formatRpFull(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function parseUnits(root) {
        try {
            var parsed = JSON.parse(root.dataset.units || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            return [];
        }
    }

    function init(root) {
        // Hero reveal
        var hero = root.querySelector('.bh-hero');
        if (hero) {
            window.setTimeout(function () {
                hero.classList.add('is-loaded');
            }, 120);
        }

        // Project cards: single open expansion
        var projectCards = Array.prototype.slice.call(root.querySelectorAll('[data-project-card]'));

        function setActiveCard(active) {
            projectCards.forEach(function (card) {
                var expand = card.querySelector('[data-project-expand]');
                var toggle = card.querySelector('[data-project-toggle]');
                var open = card === active;
                if (expand) {
                    expand.hidden = !open;
                }
                if (toggle) {
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
            });
        }

        projectCards.forEach(function (card) {
            card.addEventListener('click', function (event) {
                if (event.target.closest('a')) {
                    return;
                }
                var expand = card.querySelector('[data-project-expand]');
                if (!expand) {
                    return;
                }
                setActiveCard(expand.hidden ? card : null);
            });
        });

        // Unit comparison (choose up to 3)
        var units = parseUnits(root);
        var unitCards = Array.prototype.slice.call(root.querySelectorAll('[data-unit-card]'));
        var compareEl = root.querySelector('[data-compare]');
        var compareTable = compareEl ? compareEl.querySelector('table') : null;
        var compareReset = root.querySelector('[data-compare-reset]');
        var compareIds = [];

        function findUnit(id) {
            var matches = units.filter(function (unit) {
                return Number(unit.id) === Number(id);
            });
            return matches.length ? matches[0] : null;
        }

        function renderUnits() {
            unitCards.forEach(function (card) {
                var id = Number(card.dataset.unitId);
                var index = compareIds.indexOf(id);
                var selected = index !== -1;
                card.classList.toggle('bh-unit-card--selected', selected);
                card.setAttribute('aria-pressed', selected ? 'true' : 'false');
                var badge = card.querySelector('[data-unit-badge]');
                if (badge) {
                    badge.hidden = !selected;
                    badge.textContent = selected ? String(index + 1) : '';
                }
            });
        }

        function renderCompare() {
            if (!compareEl || !compareTable) {
                return;
            }
            var slots = compareIds.map(findUnit).filter(Boolean);
            compareEl.hidden = slots.length < 2;
            if (slots.length < 2) {
                return;
            }
            var theadRow = compareTable.querySelector('thead tr');
            var tbody = compareTable.querySelector('tbody');
            if (!theadRow || !tbody) {
                return;
            }
            theadRow.innerHTML = '';
            tbody.innerHTML = '';

            var specHeader = document.createElement('th');
            specHeader.textContent = 'Spesifikasi';
            theadRow.appendChild(specHeader);
            slots.forEach(function (unit) {
                var th = document.createElement('th');
                th.textContent = unit.name;
                theadRow.appendChild(th);
            });

            var rows = [
                ['Harga', function (unit) { return unit.price; }, true],
                ['Luas Bangunan', function (unit) { return unit.building + ' m²'; }, false],
                ['Luas Tanah', function (unit) { return unit.land + ' m²'; }, false],
                ['Kamar Tidur', function (unit) { return String(unit.bedrooms); }, false],
                ['Kamar Mandi', function (unit) { return String(unit.bathrooms); }, false],
                ['Carport', function (unit) { return String(unit.carport); }, false]
            ];

            rows.forEach(function (row) {
                var tr = document.createElement('tr');
                var label = document.createElement('td');
                label.textContent = row[0];
                tr.appendChild(label);
                slots.forEach(function (unit) {
                    var td = document.createElement('td');
                    if (row[2]) {
                        td.className = 'bh-compare__bold';
                    }
                    td.textContent = row[1](unit);
                    tr.appendChild(td);
                });
                tbody.appendChild(tr);
            });
        }

        function toggleCompare(id) {
            var index = compareIds.indexOf(id);
            if (index >= 0) {
                compareIds.splice(index, 1);
            } else if (compareIds.length < 3) {
                compareIds.push(id);
            }
            renderUnits();
            renderCompare();
        }

        unitCards.forEach(function (card) {
            var id = Number(card.dataset.unitId);
            card.addEventListener('click', function () {
                toggleCompare(id);
            });
            card.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    toggleCompare(id);
                }
            });
        });

        if (compareReset) {
            compareReset.addEventListener('click', function () {
                compareIds = [];
                renderUnits();
                renderCompare();
            });
        }

        renderUnits();
        renderCompare();

        // KPR calculator
        var kprPrice = root.querySelector('[data-kpr-price]');
        var kprDp = root.querySelector('[data-kpr-dp]');
        var priceLabel = root.querySelector('[data-kpr-price-label]');
        var dpLabel = root.querySelector('[data-kpr-dp-label]');
        var dpHint = root.querySelector('[data-kpr-dp-hint]');
        var tenorButtons = Array.prototype.slice.call(root.querySelectorAll('[data-kpr-tenor]'));
        var rateButtons = Array.prototype.slice.call(root.querySelectorAll('[data-kpr-rate]'));
        var outPokok = root.querySelector('[data-kpr-pokok]');
        var outBunga = root.querySelector('[data-kpr-bunga]');
        var outCicilan = root.querySelector('[data-kpr-cicilan]');
        var outSub = root.querySelector('[data-kpr-sub]');
        var outTotal = root.querySelector('[data-kpr-total]');
        var outCta = root.querySelector('[data-kpr-cta]');

        var kpr = {
            price: kprPrice ? (Number(kprPrice.value) || 1850000000) : 1850000000,
            dpPercent: kprDp ? (Number(kprDp.value) || 20) : 20,
            tenor: 20,
            rate: 8.5,
            rateKey: 'floating'
        };

        function renderKpr() {
            var dp = kpr.price * (kpr.dpPercent / 100);
            var pokok = kpr.price - dp;
            var months = kpr.tenor * 12;
            var monthlyRate = kpr.rate / 100 / 12;
            var cicilan;
            if (monthlyRate === 0) {
                cicilan = pokok / months;
            } else {
                var factor = Math.pow(1 + monthlyRate, months);
                cicilan = (pokok * monthlyRate * factor) / (factor - 1);
            }
            var total = cicilan * months;
            var bunga = total - pokok;

            if (priceLabel) {
                priceLabel.textContent = formatRp(kpr.price);
            }
            if (dpLabel) {
                dpLabel.textContent = kpr.dpPercent + '%';
            }
            if (dpHint) {
                dpHint.textContent = 'DP: ' + formatRp(dp);
            }
            if (outPokok) {
                outPokok.textContent = formatRpFull(pokok);
            }
            if (outBunga) {
                outBunga.textContent = formatRpFull(bunga);
            }
            if (outCicilan) {
                outCicilan.textContent = formatRpFull(cicilan);
            }
            if (outSub) {
                outSub.textContent = 'untuk ' + kpr.tenor + ' tahun · bunga ' + kpr.rate + '%';
            }
            if (outTotal) {
                outTotal.textContent = formatRpFull(total);
            }
            if (outCta) {
                var message = 'Halo Bukit Hijau, saya ingin info KPR.\n\n'
                    + 'Harga: ' + formatRp(kpr.price) + '\n'
                    + 'DP: ' + kpr.dpPercent + '% (' + formatRp(dp) + ')\n'
                    + 'Tenor: ' + kpr.tenor + ' tahun\n'
                    + 'Bunga: ' + kpr.rate + '%\n'
                    + 'Cicilan: ' + formatRpFull(cicilan) + '/bulan\n\n'
                    + 'Mohon info penawaran terbaru. Terima kasih.';
                outCta.setAttribute('href', 'https://wa.me/6285188627365?text=' + encodeURIComponent(message));
            }

            tenorButtons.forEach(function (button) {
                var active = Number(button.dataset.kprTenor) === kpr.tenor;
                button.classList.toggle('bh-chip--active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            rateButtons.forEach(function (button) {
                var active = button.dataset.kprRate === kpr.rateKey;
                button.classList.toggle('bh-rate-btn--active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        }

        if (kprPrice) {
            kprPrice.addEventListener('input', function () {
                kpr.price = Number(kprPrice.value);
                renderKpr();
            });
        }
        if (kprDp) {
            kprDp.addEventListener('input', function () {
                kpr.dpPercent = Number(kprDp.value);
                renderKpr();
            });
        }
        tenorButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                kpr.tenor = Number(button.dataset.kprTenor);
                renderKpr();
            });
        });
        rateButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                kpr.rateKey = button.dataset.kprRate;
                kpr.rate = Number(button.dataset.rate);
                renderKpr();
            });
        });

        renderKpr();

        // Register interest form -> opens WhatsApp with the default inquiry
        Array.prototype.slice.call(root.querySelectorAll('[data-lead-form]')).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                var url = form.dataset.waUrl || root.dataset.waUrl;
                if (url) {
                    window.open(url, '_blank', 'noopener,noreferrer');
                }
            });
        });

        // Site visit booking form -> builds a WhatsApp message from the fields
        Array.prototype.slice.call(root.querySelectorAll('[data-visit-form]')).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                var value = function (name) {
                    var field = form.querySelector('[name="' + name + '"]');
                    return field ? field.value : '';
                };
                var message = [
                    'Halo Bukit Hijau, saya ingin menjadwalkan kunjungan site.',
                    '',
                    'Nama: ' + value('name'),
                    'Telepon: ' + value('phone'),
                    'Cluster: ' + value('cluster'),
                    'Tanggal: ' + value('date'),
                    'Jam: ' + value('time'),
                    '',
                    'Mohon konfirmasi. Terima kasih.'
                ].join('\n');
                window.open('https://wa.me/6285188627365?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
            });
        });
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="architecture-2"]');
        if (root) {
            init(root);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
