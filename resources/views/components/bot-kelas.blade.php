{{--
    Bot cari kelas di laman utama: ibu bapa tekan pilihan, bot tunjuk jadual dan yuran.
    Tiada AI, tiada API, tiada kos. Data dari config/pakej.php (sama dengan borang /daftar).
    Bot tidak mengambil maklumat peribadi: ibu bapa isi sendiri di /daftar.
--}}
<div id="bot-kelas">
    <button type="button" class="bot-buka rounded-full" aria-haspopup="dialog" aria-label="Cari kelas dan jadual">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M10.5 3c.6 5 3.5 7.9 8.5 8.5-5 .6-7.9 3.5-8.5 8.5-.6-5-3.5-7.9-8.5-8.5 5-.6 7.9-3.5 8.5-8.5Z" /><path d="M19 2c.25 1.9 1.1 2.75 3 3-1.9.25-2.75 1.1-3 3-.25-1.9-1.1-2.75-3-3 1.9-.25 2.75-1.1 3-3Z" /></svg>
        <span>Tanya Ai</span>
    </button>

    <dialog class="bot-panel" aria-labelledby="bot-tajuk">
        <header>
            <h2 id="bot-tajuk"><span class="bot-logo"><svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M10.5 3c.6 5 3.5 7.9 8.5 8.5-5 .6-7.9 3.5-8.5 8.5-.6-5-3.5-7.9-8.5-8.5 5-.6 7.9-3.5 8.5-8.5Z" /><path d="M19 2c.25 1.9 1.1 2.75 3 3-1.9.25-2.75 1.1-3 3-.25-1.9-1.1-2.75-3-3 1.9-.25 2.75-1.1 3-3Z" /></svg></span>Cari kelas</h2>
            <button type="button" class="bot-tutup" aria-label="Tutup">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </header>
        <div class="bot-chat" role="log" aria-live="polite"></div>
        <div class="bot-pilihan"></div>
    </dialog>
</div>

<style>
/* Warna AI: hijau ke biru */
#bot-kelas { --utama: #1D4ED8; --warna: linear-gradient(135deg, #047857 0%, #0E7490 50%, #1D4ED8 100%); --lembut: #EAF5F6; --teks: #10263B; --malap: #4A6072; font-family: inherit; }
#bot-kelas button, #bot-kelas a { font: inherit; cursor: pointer; border: 0; text-decoration: none; -webkit-tap-highlight-color: transparent; touch-action: manipulation; transition: transform .15s ease; }
#bot-kelas button:active, #bot-kelas a:active { transform: scale(.96); }
#bot-kelas :is(button, a):focus-visible { outline: 3px solid #22D3EE; outline-offset: 2px; }

/* Sebelah kiri butang WhatsApp (WhatsApp: telefon 56px, desktop 64px) */
#bot-kelas .bot-buka
{ position: fixed; right: 92px; bottom: 112px; z-index: 9998; display: flex; align-items: center; gap: 8px; height: 52px; padding: 0 18px 0 14px; border-radius: 999px; background: var(--warna); color: #fff; font-size: 15px; font-weight: 700; box-shadow: 0 12px 28px -10px rgba(14, 116, 144, .75); }
/* Telefon: ikon sahaja, supaya tidak menutup butang lain */
@media (max-width: 767px) {
    #bot-kelas .bot-buka { width: 56px; height: 56px; padding: 0; justify-content: center; }
    #bot-kelas .bot-buka span { display: none; }
}
@media (min-width: 768px) { #bot-kelas .bot-buka { right: 100px; bottom: 46px; } }

#bot-kelas .bot-panel { position: fixed; inset: auto 0 0; width: 100%; max-width: none; height: min(620px, 86dvh); margin: 0; padding: 0; border: 0; border-radius: 28px 28px 0 0; background: #fff; color: var(--teks); overflow: hidden; }
#bot-kelas .bot-panel[open] { display: flex; flex-direction: column; animation: bot-naik .35s cubic-bezier(.2, .9, .3, 1); }
#bot-kelas .bot-panel::backdrop { background: rgba(8, 28, 45, .55); }
@media (min-width: 640px) { #bot-kelas .bot-panel { inset: auto 24px 24px auto; width: 400px; border-radius: 28px; } }

#bot-kelas header { display: flex; align-items: center; justify-content: space-between; padding: 12px 12px 12px 20px; }
#bot-kelas .bot-logo { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 14px; background: var(--warna); color: #fff; }
#bot-kelas h2 { display: flex; align-items: center; gap: 12px; margin: 0; font-size: 18px; font-weight: 800; }
#bot-kelas .bot-tutup { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 14px; background: var(--lembut); color: var(--teks); }

#bot-kelas .bot-chat { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; display: flex; flex-direction: column; gap: 8px; padding: 8px 16px 16px; }
#bot-kelas .bot-mesej { max-width: 85%; align-self: flex-start; padding: 12px 16px; border-radius: 18px; background: var(--lembut); font-size: 15px; line-height: 1.45; animation: bot-muncul .3s ease both; }
#bot-kelas .bot-mesej.saya { align-self: flex-end; background: var(--warna); color: #fff; }
#bot-kelas .bot-kad { align-self: stretch; padding: 16px; border-radius: 20px; background: var(--lembut); animation: bot-muncul .3s ease both; }
#bot-kelas .bot-kad h3 { margin: 0 0 4px; font-size: 18px; font-weight: 800; }
#bot-kelas .bot-kad p { margin: 0; font-size: 15px; }
#bot-kelas .bot-kad dl { display: grid; grid-template-columns: 1fr auto; gap: 4px 12px; margin: 12px 0; font-size: 14px; }
#bot-kelas .bot-kad dt { color: var(--malap); }
#bot-kelas .bot-kad dd { margin: 0; font-weight: 700; text-align: right; }
#bot-kelas .bot-daftar { display: grid; place-items: center; min-height: 48px; border-radius: 16px; background: var(--warna); color: #fff; font-size: 15px; font-weight: 700; }

/* Pilihan di bawah: dekat ibu jari */
#bot-kelas .bot-pilihan { display: flex; flex-wrap: wrap; gap: 8px; padding: 12px 16px max(env(safe-area-inset-bottom), 16px); border-top: 1px solid #DCEBED; }
#bot-kelas .bot-pilihan > * { display: inline-flex; align-items: center; min-height: 44px; padding: 0 16px; border-radius: 14px; background: #DDF1F2; color: var(--utama); font-size: 15px; font-weight: 700; }

@supports (corner-shape: squircle) {
    #bot-kelas .bot-daftar, #bot-kelas .bot-tutup, #bot-kelas .bot-mesej, #bot-kelas .bot-kad, #bot-kelas .bot-pilihan > * { border-radius: 28px; corner-shape: squircle; }
}
.dark #bot-kelas .bot-panel { --lembut: #1B3345; --teks: #E8F4F6; --malap: #A6BECB; background: #0F2130; color: var(--teks); }
.dark #bot-kelas .bot-pilihan { border-color: rgba(255, 255, 255, .08); }
.dark #bot-kelas .bot-pilihan > * { background: #1E4152; color: #D5F5F6; }

@keyframes bot-naik { from { opacity: 0; transform: translateY(40px); } }
@keyframes bot-muncul { from { opacity: 0; transform: translateY(8px); } }
@media (prefers-reduced-motion: reduce) {
    #bot-kelas * { animation: none !important; transition: none !important; }
}
</style>

<script>
(() => {
    const KELAS = @json(config('pakej.kelas'));
    const HARI = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu', 'Ahad'];
    const ADMIN = 'https://wa.me/{{ config('pusat.telefon_admin') }}?text=Infotuisyen';

    const bot = document.getElementById('bot-kelas');
    const panel = bot.querySelector('.bot-panel');
    const chat = bot.querySelector('.bot-chat');
    const pilihan = bot.querySelector('.bot-pilihan');

    const buat = (tag, kelas, teks) => {
        const el = document.createElement(tag);
        if (kelas) el.className = kelas;
        if (teks) el.textContent = teks;
        return el;
    };
    const tambah = (el) => {
        chat.append(el);
        chat.scrollTo({ top: chat.scrollHeight });
    };
    const kata = (teks, saya = false) => tambah(buat('p', saya ? 'bot-mesej saya' : 'bot-mesej', teks));

    // senarai: [label, fungsi | link]
    const tanya = (senarai) => {
        pilihan.replaceChildren(...senarai.map(([label, tindakan]) => {
            if (typeof tindakan === 'string') {
                const a = buat('a', '', label);
                a.href = tindakan;
                a.target = '_blank';
                a.rel = 'noopener';
                return a;
            }
            const b = buat('button', '', label);
            b.type = 'button';
            b.onclick = () => { kata(label, true); tindakan(); pilihan.querySelector('button')?.focus({ preventScroll: true }); };
            return b;
        }));
        chat.scrollTo({ top: chat.scrollHeight });
    };

    const kad = (k) => {
        const el = buat('article', 'bot-kad');
        const dl = buat('dl');
        for (const [nama, nilai] of [['Yuran sebulan', `RM${k.yuran}`], ['Bayaran pertama', `RM${k.jumlah}`]]) {
            dl.append(buat('dt', '', nama), buat('dd', '', nilai));
        }
        const daftar = buat('a', 'bot-daftar', 'Daftar kelas ini');
        daftar.href = `/daftar?kelas=${encodeURIComponent(k.nama)}`;
        el.append(buat('h3', '', k.nama), buat('p', '', `${k.hari.join(' & ')}, ${k.masa}`), dl, daftar);
        tambah(el);
    };

    const selepas = () => tanya([['Cari kelas lain', ikutKelas], ['Cari ikut hari', ikutHari], ['Tanya admin', ADMIN]]);

    const ikutKelas = () => {
        kata('Anak masuk kelas mana?');
        tanya(KELAS.map((k) => [k.nama, () => { kad(k); selepas(); }]));
    };
    const ikutHari = () => {
        kata('Hari apa yang sesuai?');
        tanya(HARI.filter((h) => KELAS.some((k) => k.hari.includes(h))).map((h) => [h, () => {
            KELAS.filter((k) => k.hari.includes(h)).forEach(kad);
            selepas();
        }]));
    };

    bot.querySelector('.bot-buka').onclick = () => {
        if (!chat.childElementCount) {
            kata('Salam! Nak cari jadual dan kelas macam mana?');
            tanya([['Ikut kelas anak', ikutKelas], ['Ikut hari', ikutHari], ['Tanya admin', ADMIN]]);
        }
        panel.showModal();
    };
    bot.querySelector('.bot-tutup').onclick = () => panel.close();
    panel.onclick = (e) => { if (e.target === panel) panel.close(); }; // tekan luar = tutup
})();
</script>
