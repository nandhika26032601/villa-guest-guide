(function ($) {
    'use strict';
    const guide = window.VILLA_GUIDE_DATA || {};

    const lexicon = {
        en: {
            navEssentials: 'Essentials', navAssistance: 'Assistance', navSafety: 'Safety', navExplore: 'Explore', needHelp: 'Need help?',
            eyebrow: 'JEPARA, INDONESIA', heroTitle: 'Welcome,<br>', heroSubtitle: 'We are happy to have you. Everything you need for your stay is here.', exploreGuide: 'Explore the guide', talkToTeam: 'Need help?', heroFootnote: 'A little more ease, a lot more time to unwind.', visualLabel: 'Q Residence', floatingCaption: 'MAKE YOURSELF AT HOME', floatingText: "We're happy you're here.",
            quickWifiTitle: 'Get connected', quickWifiSub: 'Wi-Fi & password', quickHelpTitle: "We're here to help", quickHelpSub: 'Villa manager', quickMealsTitle: 'Meal times', quickMealsSub: 'Breakfast & more', quickSafetyTitle: 'Stay safe', quickSafetySub: 'Emergency contacts',
            sectionOne: '01 / YOUR PEOPLE', helpTitle: 'A friendly face, any time.', helpSubtitle: 'For fresh towels, housekeeping, breakfast requests or anything else, our villa team is here for you.', replyNotice: 'We usually reply within 10 minutes',
            sectionTwo: '02 / THE ESSENTIALS', essentialsTitle: 'The little things, sorted.', essentialsSubtitle: 'Everything to help you settle in and make the most of your stay.', easyAccess: 'EASY ACCESS', wifiTitle: 'Wi-Fi, ready for you.', wifiSubtitle: 'Stay connected, share the moments, and make yourself at home.', networkLabel: 'NETWORK', passwordLabel: 'PASSWORD', copyPassword: 'Copy password', showPassword: 'Show password', hidePassword: 'Hide password', dailyDining: 'DAILY DINING', mealsTitle: 'Good food, good days.', mealsSubtitle: 'A little fuel for your adventures, at a relaxed pace.', allergiesNote: 'Please tell our team if you have any food allergies.',
            breakfast: 'Breakfast', lunch: 'Lunch', dinner: 'Dinner', breakfastDesc: 'American breakfast. Nasi goreng on request. Coffee, tea or matcha.', lunchDesc: 'Usually served around midday.', dinnerDesc: 'Usually served in the evening.', usually: 'usually',
            waterTitle: 'Drinking water', waterDesc: "Please don't drink tap water. Fresh drinking water is provided — ask the villa manager whenever you need more.", dogsTitle: 'Our four-legged friends', dogsDesc: 'Dogs live on the property and are cared for by our team. If you prefer some distance or have an allergy, just let us know.',
            sectionThree: '03 / PEACE OF MIND', safetyTitle: "You're in good hands.", safetySubtitle: 'Important information, easy to find whenever you need it.', emergencyTitle: 'Emergency numbers', emergencySubtitle: 'Tap a number to call from your phone.', general: 'General', police: 'Police', ambulance: 'Ambulance', fire: 'Fire', nearestHospital: 'NEAREST HOSPITAL', callHospital: 'Call hospital', viewMap: 'View map', emergencyNote: 'For urgent assistance, contact emergency services first.',
            sectionFour: '04 / GOOD TO KNOW', moreTitle: 'More about your stay.', moreSubtitle: 'Helpful details and a few simple house guidelines.', rulesTitle: 'House rules', rulesBody: '<strong>No smoking inside the rooms.</strong> Outdoor smoking is permitted; please use an ashtray and extinguish cigarettes fully.', rulesPending: 'Quiet hours and visitor rules will be added soon.', stayBasicsTitle: 'Stay basics', comingSoon: 'COMING SOON', stayBasicsBody: 'Check-in, check-out, housekeeping, air conditioning, TV, hot water and safe box.', poolTitle: 'Pool, safety & evacuation', poolBody: 'Pool hours, evacuation routes, assembly point, first-aid kit and fire extinguisher details.', aroundTitle: 'Around Jepara', aroundBody: 'Restaurants, shops, pharmacies, ATMs, activities and transportation recommendations.', checkoutTitle: 'Until next time.', checkoutBody: 'Check-out instructions and a way to leave feedback will be available soon. We hope you enjoy every moment of your stay.',
            footerMessage: 'Made for an easier, warmer stay in Jepara.', backToTop: 'Back to top', footerDisclaimer: 'Guest information · English / Bahasa Indonesia', mobileHome: 'Home', mobileHelp: 'Help', mobileSafety: 'Safety',
            onDuty: 'On duty now', call: 'Call', whatsapp: 'WhatsApp', phoneMissing: 'Contact number has not been configured yet.', copied: 'Wi-Fi password copied!', copyFailed: 'Could not copy automatically. Please select the password.', networkUnknown: 'Wi-Fi is not configured',
            offDuty: 'Off duty', onLeave: 'On leave', unavailable: 'Unavailable', inactive: 'Inactive', onDutyTeam: 'Available to assist you', scheduledTeam: 'Available during scheduled working hours',
            onLeaveTeam: 'Currently on leave', unavailableTeam: 'Currently unavailable', noWorkingShift: 'No working schedule', dayShift: 'Day shift', nightShift: 'Night shift',
            workingDays: [
                'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'
            ], everyDay: 'Every day', allDay: 'All day', connectWifi: "Tap to Connect",
        },
        id: {
            navEssentials: 'Kebutuhan utama', navAssistance: 'Bantuan', navSafety: 'Keamanan', navExplore: 'Informasi', needHelp: 'Butuh bantuan?',
            eyebrow: 'JEPARA, INDONESIA', heroTitle: 'Selamat Datang,<br>', heroSubtitle: 'Seluruh informasi untuk pengalaman menginap yang nyaman dan berkesan, tersusun praktis dalam satu tempat.', exploreGuide: 'Jelajahi panduan', talkToTeam: 'Hubungi tim villa', heroFootnote: 'Lebih praktis, lebih banyak waktu untuk bersantai.', visualLabel: 'ILUSTRASI VILLA', floatingCaption: 'SELAMAT MENIKMATI', floatingText: 'Senang menyambut Anda.',
            quickWifiTitle: 'Hubungkan perangkat', quickWifiSub: 'Wi-Fi & kata sandi', quickHelpTitle: 'Kami siap membantu', quickHelpSub: 'Pengelola villa', quickMealsTitle: 'Jam makan', quickMealsSub: 'Sarapan & lainnya', quickSafetyTitle: 'Tetap aman', quickSafetySub: 'Kontak darurat',
            sectionOne: '01 / TIM KAMI', helpTitle: 'Selalu ada yang membantu.', helpSubtitle: 'Butuh handuk tambahan, layanan kebersihan, sarapan lebih awal, atau bantuan lain? Tim villa siap membantu.', replyNotice: 'Biasanya kami membalas dalam 10 menit',
            sectionTwo: '02 / INFORMASI UTAMA', essentialsTitle: 'Semua kebutuhan lebih mudah.', essentialsSubtitle: 'Informasi praktis agar Anda betah dan menikmati masa menginap.', easyAccess: 'AKSES MUDAH', wifiTitle: 'Wi-Fi siap digunakan.', wifiSubtitle: 'Tetap terhubung dan bagikan momen spesial selama menginap.', networkLabel: 'JARINGAN', passwordLabel: 'KATA SANDI', copyPassword: 'Salin kata sandi', showPassword: 'Tampilkan kata sandi', hidePassword: 'Sembunyikan kata sandi', dailyDining: 'JADWAL MAKAN', mealsTitle: 'Makan enak, hari menyenangkan.', mealsSubtitle: 'Nikmati santapan dengan jadwal yang santai.', allergiesNote: 'Mohon informasikan alergi makanan kepada tim kami.',
            breakfast: 'Sarapan', lunch: 'Makan siang', dinner: 'Makan malam', breakfastDesc: 'Sarapan ala Amerika. Nasi goreng tersedia atas permintaan. Kopi, teh, atau matcha.', lunchDesc: 'Biasanya disajikan sekitar tengah hari.', dinnerDesc: 'Biasanya disajikan pada malam hari.', usually: 'sekitar',
            waterTitle: 'Air minum', waterDesc: 'Jangan minum air dari keran. Air minum telah disediakan — hubungi pengelola villa jika membutuhkan tambahan.', dogsTitle: 'Sahabat berbulu kami', dogsDesc: 'Terdapat anjing yang tinggal di properti dan dirawat tim kami. Bila Anda alergi, takut, atau ingin menjaga jarak, beri tahu pengelola villa.',
            sectionThree: '03 / KEAMANAN & KENYAMANAN', safetyTitle: 'Keamanan Anda prioritas kami.', safetySubtitle: 'Informasi penting yang mudah ditemukan saat dibutuhkan.', emergencyTitle: 'Nomor darurat', emergencySubtitle: 'Ketuk nomor untuk menelepon melalui ponsel.', general: 'Darurat umum', police: 'Polisi', ambulance: 'Ambulans', fire: 'Pemadam kebakaran', nearestHospital: 'RUMAH SAKIT TERDEKAT', callHospital: 'Hubungi RS', viewMap: 'Lihat peta', emergencyNote: 'Untuk kondisi darurat, hubungi layanan darurat terlebih dahulu.',
            sectionFour: '04 / PANDUAN MENGINAP', moreTitle: 'Lebih banyak hal penting.', moreSubtitle: 'Beragam informasi dan aturan sederhana selama menginap.', rulesTitle: 'Peraturan villa', rulesBody: '<strong>Dilarang merokok di dalam kamar.</strong> Merokok diperbolehkan di luar ruangan; gunakan asbak dan pastikan rokok benar-benar padam.', rulesPending: 'Ketentuan jam tenang dan tamu akan ditambahkan.', stayBasicsTitle: 'Informasi menginap', comingSoon: 'SEGERA HADIR', stayBasicsBody: 'Check-in, check-out, kebersihan, AC, TV, air panas, dan brankas.', poolTitle: 'Kolam, keselamatan & evakuasi', poolBody: 'Jam kolam renang, rute evakuasi, titik kumpul, P3K, dan alat pemadam kebakaran.', aroundTitle: 'Seputar Jepara', aroundBody: 'Rekomendasi restoran, toko, apotek, ATM, wisata, dan transportasi.', checkoutTitle: 'Sampai jumpa lagi.', checkoutBody: 'Panduan check-out dan formulir masukan segera tersedia. Semoga pengalaman menginap Anda menyenangkan.',
            footerMessage: 'Dibuat agar pengalaman menginap di Jepara lebih mudah dan hangat.', backToTop: 'Kembali ke atas', footerDisclaimer: 'Panduan tamu · English / Bahasa Indonesia', mobileHome: 'Beranda', mobileHelp: 'Bantuan', mobileSafety: 'Darurat',
            onDutyTeam: 'Siap membantu Anda', scheduledTeam: 'Bertugas pada shift berikutnya', call: 'Telepon', whatsapp: 'WhatsApp', dayShift: 'Shift pagi', nightShift: 'Shift malam', phoneMissing: 'Nomor kontak belum dikonfigurasi.', copied: 'Kata sandi Wi-Fi berhasil disalin!', copyFailed: 'Tidak bisa menyalin otomatis. Silakan pilih kata sandi.', networkUnknown: 'Wi-Fi belum dikonfigurasi',
            onDuty: 'Sedang bertugas', offDuty: 'Di luar jam kerja', onLeave: 'Sedang cuti', unavailable: 'Tidak tersedia', inactive: 'Tidak aktif',
            onDutyTeam: 'Siap membantu Anda', scheduledTeam: 'Tersedia sesuai jadwal kerja', onLeaveTeam: 'Saat ini sedang cuti', unavailableTeam: 'Saat ini tidak tersedia',
            noWorkingShift: 'Belum ada jadwal kerja', noContacts: 'Tidak ada pengelola villa yang tersedia.', dayShift: 'Shift siang', nightShift: 'Shift malam',
            workingDays: [
                'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'
            ],
            everyDay: 'Setiap hari',
            allDay: 'Sepanjang hari', connectWifi: "Ketuk untuk Terhubung",
        }
    };

    let lang = 'en';
    try { lang = localStorage.getItem('villa-guide-lang') === 'id' ? 'id' : 'en'; } catch (e) { }
    const visibleWifiPasswords = new Set();
    let refreshingContacts = false;
    let toastTimer;
    function t(key) { return (lexicon[lang] && lexicon[lang][key]) || lexicon.en[key] || key; }
    function safe(value) { return String(value == null ? '' : value).replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch])); }
    function svg(name) { return '<svg class="icon" aria-hidden="true"><use href="#i-' + name + '"/></svg>'; }
    function showToast(message) { clearTimeout(toastTimer); $('#toastText').text(message); $('#actionToast').addClass('show'); toastTimer = setTimeout(() => $('#actionToast').removeClass('show'), 3000); }
    function onDuty(person) {
        return person.status === 'ON_DUTY';
    }
    function getContactStatus(person) {
        const statuses = {
            ON_DUTY: {
                label: 'onDuty',
                description: 'onDutyTeam',
                className: 'active',
                active: true
            },
            OFF_DUTY: {
                label: 'offDuty',
                description: 'scheduledTeam',
                className: 'off-duty',
                active: false
            },
            ON_LEAVE: {
                label: 'onLeave',
                description: 'onLeaveTeam',
                className: 'on-leave',
                active: false
            },
            UNAVAILABLE: {
                label: 'unavailable',
                description: 'unavailableTeam',
                className: 'unavailable',
                active: false
            },
            INACTIVE: {
                label: 'inactive',
                description: 'unavailableTeam',
                className: 'inactive',
                active: false
            }
        };

        return statuses[person.status] ?? statuses.UNAVAILABLE;
    }

    function renderContacts() {
        const contacts = Array.isArray(guide.contacts)
            ? guide.contacts
            : [];

        const $root = $('#contactCards').empty();

        if (!contacts.length) {
            $root.html(`
            <div class="col-12 text-center text-muted py-5">
                ${safe(t('noContacts'))}
            </div>
        `);

            return;
        }

        contacts.forEach((person, index) => {

            const status = getContactStatus(person);

            const phone = String(person.phone || '')
                .replace(/[^+\d]/g, '');

            const whatsapp = String(person.whatsapp || '')
                .replace(/\D/g, '');

            const initials = person.initials ||
                String(person.name || '?').substring(0, 1);

            const $col = $('<div class="col-lg-6"></div>');

            const isAndroid = /Android/i.test(navigator.userAgent);

            const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);

            let whatsappUrl;

            if (isAndroid) {

                whatsappUrl =
                    `intent://send?phone=${whatsapp}#Intent;scheme=whatsapp;package=com.whatsapp;end`;

            } else if (isIOS) {

                whatsappUrl = `whatsapp://send?phone=${whatsapp}`;

            } else {

                whatsappUrl = `https://wa.me/${whatsapp}`;

            }

            const markup = `
            <article class="contact-card ${status.active ? 'current' : ''}">

                <div class="contact-top">

                    <div class="avatar ${index % 2 ? 'alt' : ''}">
                        ${safe(initials)}
                    </div>

                    <div class="contact-person">

                        <strong>
                            ${safe(person.name || '—')}
                        </strong>

                        <small>
                            ${safe(person.position || 'Villa Manager')}
                        </small>

                        ${getContactWorkingHours(person)}

                    </div>

                    <span class="shift-pill ${status.className}">
                        ${status.active ? '● ' : ''}
                        ${safe(t(status.label))}
                    </span>

                </div>

                <div class="contact-divider"></div>

                <div class="contact-blurb">

                    ${svg('clock')}

                    <span>
                        ${safe(t(status.description))}
                    </span>

                </div>

                <div class="contact-actions">

                    <!-- PHONE CALL -->

                    <a class="contact-btn call-btn"
                        ${phone
                    ? `href="tel:${safe(phone)}"`
                    : 'href="#" data-unconfigured="true"'
                }>

                        ${svg('phone')}
                        ${safe(t('call'))}

                    </a>

                    <!-- WHATSAPP -->

                 <a class="contact-btn whatsapp"
                    ${whatsapp ? `href="${safe(whatsappUrl)}"
                    ${!isAndroid && !isIOS
                        ? 'target="_blank" rel="noopener noreferrer"'
                        : ''
                    }
                `
                    : 'href="#" data-unconfigured="true"'
                }>

                    ${svg('message')}
                    ${safe(t('whatsapp'))}

                </a>

                </div>

            </article>
        `;

            $col.html(markup).appendTo($root);
        });
    }


    function renderMeals() {
        const meals = Array.isArray(guide.meals)
            ? guide.meals
            : [];

        const $list = $('#mealList').empty();

        meals.forEach((item) => {
            const locale = lang === 'id' ? 'id' : 'en';

            const name =
                item.name?.[locale] ||
                item.name?.en ||
                t(item.key || 'breakfast');

            const description =
                item.description?.[locale] ||
                item.description?.en ||
                t((item.key || 'breakfast') + 'Desc');

            const formatted =
                (item.approximate ? t('usually') + ' ' : '') +
                (item.time || '—');

            const icon = item.icon || 'utensils';

            const markup = `
            <div class="meal-item">
                <div class="meal-icon">
                    ${svg(icon)}
                </div>

                <div class="meal-info">
                    <strong>${safe(name)}</strong>
                    <small>${safe(description)}</small>
                </div>

                <span class="meal-time">
                    ${safe(formatted)}
                </span>
            </div>
        `;

            $list.append(markup);
        });
    }

    function renderBeverages() {
        const beverages = Array.isArray(guide.beverages)
            ? guide.beverages
            : [];

        const $list = $('#beverageList').empty();

        beverages.forEach((item) => {
            const locale = lang === 'id' ? 'id' : 'en';

            const name =
                item.name?.[locale] ||
                item.name?.en ||
                '';

            const description =
                item.description?.[locale] ||
                item.description?.en ||
                '';

            const formatted = item.time
                ? (item.approximate ? t('usually') + ' ' : '') + item.time
                : t('allDay');

            const markup = `
            <div class="beverage-item">

                <div class="meal-info">
                    <strong>${safe(name)}</strong>

                    ${description
                    ? `<small>${safe(description)}</small>`
                    : ''
                }
                </div>

                <span class="meal-time">
                    ${safe(formatted)}
                </span>

            </div>
        `;

            $list.append(markup);
        });
    }

    function renderEmergency() {

        const $container = $('#emergencyList');

        $container.empty();

        const emergencies = Array.isArray(guide.emergency)
            ? guide.emergency
            : [];

        const lang = (
            document.documentElement.lang || 'en'
        ).toLowerCase().split('-')[0];

        emergencies.forEach(item => {

            const name = lang === 'id'
                ? item.name_id || item.name_en
                : item.name_en || item.name_id;

            const display = item.number || '—';

            const rawDial = String(
                item.dial || item.number || ''
            ).trim();

            const dial = /^\+?[\d\s().-]+$/.test(rawDial)
                ? rawDial.replace(/[^\d+]/g, '')
                : '';

            const validDial = /^\+?\d+$/.test(dial);

            const markup = `
            <div class="col-6">

                <a class="emergency-item"
                    ${validDial
                    ? `href="tel:${safe(dial)}"`
                    : 'aria-disabled="true"'}>

                    <span>
                        <strong>
                            ${safe(display)}
                        </strong>

                        <small>
                            ${safe(name || '—')}
                        </small>
                    </span>

                    ${svg('arrow')}

                </a>

            </div>
        `;

            $container.append(markup);

        });
    }
    function renderHospital() {
        const hospital = guide.hospital || {};
        $('#hospitalName').text(hospital.name || '—');
        $('#hospitalAddress').text(hospital.address || '—');
        const phone = String(hospital.phone || '').replace(/[^+\d]/g, '');
        $('#hospitalPhone').attr('href', phone ? 'tel:' + phone : '#').attr('data-unconfigured', phone ? 'false' : 'true');
        const q = [hospital.name || '', hospital.address || ''].filter(Boolean).join(', ');
        $('#hospitalMap').attr('href', 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(q));
    }
    function renderWifi() {
        const networks = Array.isArray(guide.wifi)
            ? guide.wifi
            : [];

        const $list = $('#wifiList').empty();

        if (!networks.length) {
            $list.append(
                $('<div>', {
                    class: 'wifi-credentials text-muted',
                    text: t('networkUnknown')
                })
            );

            return;
        }

        networks.forEach((wifi, index) => {
            const wifiId = String(wifi.id ?? index);
            const isVisible = visibleWifiPasswords.has(wifiId);
            const hasPassword = Boolean(wifi.password);

            const password = !hasPassword
                ? '—'
                : isVisible
                    ? wifi.password
                    : '••••••••';

            const passwordLabel = t(
                isVisible ? 'hidePassword' : 'showPassword'
            );

            const markup = `
            <div class="wifi-network">

                <div class="wifi-credentials">

                    <div class="wifi-field">
                        <span>${safe(t('networkLabel'))}</span>
                        <strong>
                            ${safe(wifi.ssid || t('networkUnknown'))}
                        </strong>
                    </div>

                    <div class="wifi-field">
                        <span>${safe(t('passwordLabel'))}</span>

                        <div class="d-flex gap-2 align-items-center">

                            <strong class="wifi-password">
                                ${safe(password)}
                            </strong>

                            <button type="button"
                                class="bare-icon-button toggle-wifi-password"
                                data-id="${safe(wifiId)}"
                                aria-label="${safe(passwordLabel)}"
                                title="${safe(passwordLabel)}"
                                aria-pressed="${isVisible}"
                                ${!hasPassword ? 'disabled' : ''}>

                                ${svg(isVisible ? 'eye-off' : 'eye')}

                            </button>

                        </div>
                    </div>

                </div>

                <button type="button"
                    class="full-action copy-wifi-password"
                    data-id="${safe(wifiId)}"
                    ${!hasPassword ? 'disabled' : ''}>

                    ${svg('copy')}

                    <span>${safe(t('copyPassword'))}</span>

                    <svg class="icon small-arrow">
                        <use href="#i-arrow" />
                    </svg>

                </button>

            </div>
        `;

            $list.append(markup);
        });
    }
    function applyLanguage(next) {
        lang = next === 'id' ? 'id' : 'en';
        try { localStorage.setItem('villa-guide-lang', lang); } catch (e) { }
        $('html').attr('lang', lang);
        $('.lang-btn').each(function () { const active = $(this).data('lang') === lang; $(this).toggleClass('active', active).attr('aria-pressed', String(active)); });
        $('[data-i18n]').each(function () { const key = $(this).attr('data-i18n'); if (key === 'heroTitle' || key === 'rulesBody') { $(this).html(t(key)); } else { $(this).text(t(key)); } });
        renderContacts(); renderMeals(); renderEmergency(); renderWifi(); renderHospital(); renderBeverages(); renderFloatingWifiButton();
    }
    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
        return new Promise((resolve, reject) => {
            const $tmp = $('<textarea>').val(text).css({ position: 'fixed', top: '-1000px', opacity: 0 }).appendTo('body');
            $tmp[0].focus(); $tmp[0].select(); let result = false;
            try { result = document.execCommand('copy'); } catch (e) { }
            $tmp.remove(); result ? resolve() : reject(new Error('Could not copy'));
        });
    }
    function getContactWorkingHours(person) {
        const shifts = Array.isArray(person.shifts)
            ? person.shifts
            : [];

        if (!shifts.length) {
            return safe(t('noWorkingShift'));
        }

        const dayLabels = lexicon[lang].workingDays;

        return shifts.map(shift => {
            const start = String(shift.start_time || '').substring(0, 5);
            const end = String(shift.end_time || '').substring(0, 5);

            const days = [...new Set(
                (shift.days || []).map(Number)
            )]
                .filter(day => day >= 1 && day <= 7)
                .sort((a, b) => a - b);

            const workingDays = days.length === 7
                ? t('everyDay')
                : days.map(day => dayLabels[day - 1]).join(', ');

            return `
            <div class="contact-working-shift">
                <span>
                    ${safe(start)} – ${safe(end)}
                </span>

                <span class="working-days">
                    · ${safe(workingDays)}
                </span>
            </div>
        `;
        }).join('');
    }

    function refreshContacts() {
        const url = window.VILLA_GUIDE_ROUTES?.contacts;

        if (!url || refreshingContacts) return;

        refreshingContacts = true;

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            cache: false,

            success: function (response) {
                if (Array.isArray(response.contacts)) {
                    guide.contacts = response.contacts;

                    renderContacts();
                }
            },

            error: function (xhr) {
                console.error(
                    'Failed to refresh villa manager contacts.',
                    xhr.status
                );
            },

            complete: function () {
                refreshingContacts = false;
            }
        });
    }

    function getActiveWifi() {

        const wifiList = window.VILLA_GUIDE_DATA?.wifi ?? [];

        return Array.isArray(wifiList) ? wifiList : [];

    }

    function renderFloatingWifiButton() {

        const wifi = getFirstActiveWifi();
        console.log('Rendering floating Wi-Fi button. Active Wi-Fi:', wifi);

        const $button = $('#floatingWifiConnect');

        if (!$button.length) {
            return;
        }

        if (!wifi) {

            $button
                .addClass('d-none')
                .removeAttr('data-id');

            return;

        }

        $button
            .attr('data-id', wifi.id)
            .attr('title', `Connect to ${wifi.ssid}`)
            .removeClass('d-none');

    }

    function getFirstActiveWifi() {

        return getActiveWifi()[0] ?? null;

    }

    $(function () {
        $('#footerYear').text(new Date().getFullYear());
        applyLanguage(lang);
        $('.lang-btn').on('click', function () { applyLanguage($(this).data('lang')); });
        // $('#togglePassword').on('click', function () { visiblePassword = !visiblePassword; renderWifi(); });
        // $('#copyWifi').on('click', function () { const pass = guide.wifi && guide.wifi.password; if (!pass) { showToast(t('networkUnknown')); return; } copyText(pass).then(() => showToast(t('copied'))).catch(() => { visiblePassword = true; renderWifi(); showToast(t('copyFailed')); }); });
        $(document).on('click', '[data-unconfigured="true"]', function (e) { e.preventDefault(); showToast(t('phoneMissing')); });
        $('.mobile-bottom-nav a').on('click', function () { $('.mobile-bottom-nav a').removeClass('active'); $(this).addClass('active'); });
        $('#wifiList').on('click', '.toggle-wifi-password', function () {
            const wifiId = String($(this).attr('data-id'));

            if (visibleWifiPasswords.has(wifiId)) {
                visibleWifiPasswords.delete(wifiId);
            } else {
                visibleWifiPasswords.add(wifiId);
            }

            renderWifi();
            renderFloatingWifiButton();
        });

        $('#wifiList').on('click', '.copy-wifi-password', async function () {
            const wifiId = String($(this).attr('data-id'));

            const networks = Array.isArray(guide.wifi)
                ? guide.wifi
                : [];

            const wifi = networks.find((item, index) =>
                String(item.id ?? index) === wifiId
            );

            if (!wifi?.password) return;

            try {
                await copyText(wifi.password);

                showToast(t('copied'));
            } catch (error) {
                showToast(t('copyFailed'));
            }
        });

        setInterval(refreshContacts, 60000);
    });
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            refreshContacts();
        }
    });


    function connectWifi(wifiId = null) {

        const wifiList = getActiveWifi();

        const wifi = wifiId
            ? wifiList.find(item =>
                String(item.id) === String(wifiId)
            )
            : wifiList[0];

        if (!wifi) {
            return;
        }

        if (wifi.connection_type !== 'captive_portal') {

            showWifiConnectionModal(wifi);

            return;
        }

        const form = document.getElementById('wifiConnectForm');

        form.action = window.WIFI_CONNECT_URL.replace(
            '__ID__',
            encodeURIComponent(wifi.id)
        );

        form.requestSubmit();
    }

    function showWifiConnectionModal(wifi) {

        if (!wifi) {
            return;
        }

        $('#modalWifiSsid').val(wifi.ssid ?? '');
        $('#modalWifiPassword').val(wifi.password ?? '');

        const modal = document.getElementById('wifiConnectionModal');

        if (!modal) {
            console.error('Wi-Fi connection modal not found.');
            return;
        }

        bootstrap.Modal.getOrCreateInstance(modal).show();
    }

    $(document).on('click', '#copyModalWifiPassword', async function () {

        const password = $('#modalWifiPassword').val();
        const $button = $(this);
        const originalText = $button.text();

        try {

            await navigator.clipboard.writeText(password);

            $button.text('Copied!');

            setTimeout(() => {
                $button.text(originalText);
            }, 2000);

        } catch (error) {

            $('#modalWifiPassword').trigger('select');

        }
    });

    $(document)
        .off('click.wifiConnect',
            '.btn-wifi-connect, #floatingWifiConnect'
        )
        .on('click.wifiConnect',
            '.btn-wifi-connect, #floatingWifiConnect',
            function (e) {

                e.preventDefault();

                const wifiId = $(this).attr('data-id') || null;

                connectWifi(wifiId);

            }
        );

})(jQuery);
