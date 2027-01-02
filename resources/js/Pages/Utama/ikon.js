// Ikon garisan (24x24) dan ikon subjek dua warna (48x48: --a gelap, --b terang)
export const garis = {
    kalendar: '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/>',
    buku: '<path d="M12 6.5C10 5 7 4.500 3 4.500v14c4 0 7 .5 9 2 2-1.500 5-2 9-2v-14c-4 0-7 .5-9 2ZM12 6.500v14"/>',
    orang: '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.500-6 8-6s8 2 8 6"/>',
    pin: '<path d="M12 21.500c4.500-4.500 7-8 7-11.500a7 7 0 1 0-14 0c0 3.500 2.500 7 7 11.500Z"/><circle cx="12" cy="10" r="2.500"/>',
    cari: '<circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500 21 21"/>',
    kanan: '<path d="m9 5 7 7-7 7"/>',
    tanda: '<path d="m5 12.500 4.500 4.500L19 7.500"/>',
    duit: '<rect x="2.500" y="6" width="19" height="12.500" rx="2.500"/><circle cx="12" cy="12.200" r="2.700"/><path d="M6 9.500v.01M18 15v.01"/>',
    borang: '<path d="M6 3h8l4 4v14H6V3ZM14 3v4h4M9 12h6M9 16h4"/>',
    loceng: '<path d="M6 17V11a6 6 0 1 1 12 0v6l1.500 1.500h-15L6 17ZM10 21h4"/>',
    wasap: '<path d="M3 21l1.400-4.700A9 9 0 1 1 7.900 19.700L3 21Z"/><path fill="currentColor" stroke="none" d="M9.200 7.300c-.2-.5-.4-.5-.7-.5-.6 0-1.500.6-1.500 2 0 2.900 3.900 7.100 7.200 7.100 1.500 0 2.400-.9 2.400-2 0-.3-.1-.4-.3-.5l-1.900-.9c-.3-.1-.5-.1-.7.2l-.6.8c-.2.2-.4.2-.6.1-1.300-.6-2.500-1.600-3.100-2.900-.1-.2 0-.4.1-.5l.5-.6c.2-.2.2-.4.1-.6l-.9-1.700Z"/>',
}

export const subjek = {
    'Semua': '<g fill="var(--a)"><rect x="5" y="5" width="17" height="17" rx="5"/><rect x="26" y="26" width="17" height="17" rx="5"/></g><g fill="var(--b)"><rect x="26" y="5" width="17" height="17" rx="5"/><rect x="5" y="26" width="17" height="17" rx="5"/></g>',
    'Bahasa Melayu': '<path fill="var(--b)" d="M24 13C19 9 12 8 4 8v28c8 0 15 1 20 5V13Z"/><path fill="var(--a)" d="M24 13c5-4 12-5 20-5v28c-8 0-15 1-20 5V13Z"/>',
    'Bahasa Inggeris': '<path fill="var(--b)" d="M18 18h22a5 5 0 0 1 5 5v11a5 5 0 0 1-5 5h-1v6l-7-6H18a5 5 0 0 1-5-5V23a5 5 0 0 1 5-5Z"/><path fill="var(--a)" fill-rule="evenodd" d="M8 4h22a5 5 0 0 1 5 5v12a5 5 0 0 1-5 5H16l-7 6v-6H8a5 5 0 0 1-5-5V9a5 5 0 0 1 5-5Zm9.300 4-5 14h3.200l1-3h4.900l1 3h3.300l-5-14h-3.400Z"/>',
    'Matematik': '<g fill="var(--a)"><path d="M10.500 3h4v8h8v4h-8v8h-4v-8h-8v-4h8Z"/><rect x="26" y="29" width="19" height="4" rx="1"/><rect x="26" y="37" width="19" height="4" rx="1"/></g><g fill="var(--b)"><rect x="26" y="11" width="19" height="4" rx="1"/><path d="m5.500 26.500 7 7 7-7 2.800 2.800-7 7 7 7-2.800 2.800-7-7-7 7-2.800-2.800 7-7-7-7Z"/></g>',
    'Sejarah': '<path fill="var(--b)" d="M12 6h24v36H12Z"/><path fill="var(--a)" d="M8 4h32a4 4 0 0 1 0 8H8a4 4 0 0 1 0-8Zm0 32h32a4 4 0 0 1 0 8H8a4 4 0 0 1 0-8ZM17 18h14v3H17Zm0 7h14v3H17Z"/>',
    'Sains': '<path fill="var(--b)" d="M18 5h12v13l11 19a5 5 0 0 1-4.300 7.500H11.300A5 5 0 0 1 7 37l11-19V5Z"/><path fill="var(--a)" d="M13.500 26h21L41 37a5 5 0 0 1-4.300 7.500H11.300A5 5 0 0 1 7 37l6.500-11Z"/><rect x="15" y="3" width="18" height="5" rx="2.500" fill="var(--a)"/>',
}
