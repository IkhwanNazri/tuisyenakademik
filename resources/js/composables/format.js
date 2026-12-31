// 50 -> "RM 50.00"
export const rm = (nilai) => `RM ${Number(nilai || 0).toFixed(2)}`

// Tukar rekod DB jadi pilihan dropdown: [{ id, nama }] -> [{ nilai, label }]
export const jadiPilihan = (senarai, label = 'nama') => senarai.map((s) => ({ nilai: s.id, label: s[label] }))
