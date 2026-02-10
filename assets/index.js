document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('waForm');

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        // Mengambil semua nilai input dan memasukkannya ke objek 'data'
        const data = {
            name: document.getElementById('name').value,
            phone: document.getElementById('phone').value,
            email: document.getElementById('email').value || '(no email provided)',
            date: document.getElementById('date').value,
            time: document.getElementById('pickup_time').value,
            service: document.getElementById('service').value,
            location: document.getElementById('location').value,
            waNumber: document.getElementById('waNumber').value
        };

        // Template Pesan dalam bentuk kalimat (Bukan list kaku lagi)
        const text = 
            `*Reservation Request for Twins Transport Bali*%0A%0A` +
            `Hello Twins Transport!%0A%0A` +
            `My name is *${data.name}*, and I'm interested in booking the *${data.service}* service for *${data.date}*.%0A%0A` +
            `I would like to be picked up at *${data.time} WITA* from *${data.location}*.%0A%0A` +
            `For coordination, you can reach me at *${data.phone}* or via email at *${data.email}*.%0A%0A` +
            `Could you please confirm your availability and the total price for this request? Thank you!%0A%0A` +
            `_Sent via twinstrans.com_`;

        // Membuka WhatsApp dengan URL yang sudah berisi pesan kalimat
        window.open(`https://wa.me/${data.waNumber}?text=${text}`, '_blank');
    });
});