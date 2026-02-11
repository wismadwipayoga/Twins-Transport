document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('waForm');
    const serviceSelect = document.getElementById('service');
    const endDateContainer = document.getElementById('endDateContainer');
    const dateStartInput = document.getElementById('date_start'); // Tambahkan variabel ini
    const dateEndInput = document.getElementById('date_end');
    const labelDateStart = document.getElementById('labelDateStart');
    const startDateCol = document.getElementById('startDateCol');

    // --- LOGIKA PEMBATALAN TANGGAL MASA LALU ---
    // Mendapatkan tanggal hari ini dalam format YYYY-MM-DD
    const today = new Date().toISOString().split('T')[0];
    
    // Set minimal tanggal untuk Start Date adalah hari ini
    dateStartInput.setAttribute('min', today);

    // Update minimal tanggal End Date berdasarkan pilihan Start Date
    dateStartInput.addEventListener('change', function() {
        if (this.value) {
            dateEndInput.setAttribute('min', this.value);
            // Jika user sudah pilih end date tapi tiba-tiba start date diubah melampaui end date
            if (dateEndInput.value && dateEndInput.value < this.value) {
                dateEndInput.value = this.value;
            }
        }
    });

    // Buat fungsi reusable untuk cek status service
    function toggleEndDate() {
    // Jika nilainya kosong (Select our service...) atau bukan Custom Tour
        if (serviceSelect.value === 'Custom Tour') {
            endDateContainer.style.display = 'block';
            dateEndInput.setAttribute('required', 'required');
            labelDateStart.innerText = 'Start Date';
            startDateCol.classList.remove('col-md-12');
            startDateCol.classList.add('col-md-3');
        } else {
            // Ini akan lari ke sini jika user belum memilih apa-apa
            endDateContainer.style.display = 'none';
            dateEndInput.removeAttribute('required');
            dateEndInput.value = ''; 
            labelDateStart.innerText = 'Date';
            startDateCol.classList.remove('col-md-3');
            startDateCol.classList.add('col-md');
        }
    }

    serviceSelect.addEventListener('change', toggleEndDate);
    toggleEndDate();

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const data = {
            name: document.getElementById('name').value,
            phone: document.getElementById('phone').value,
            email: document.getElementById('email').value || '(no email provided)',
            service: serviceSelect.value,
            dateStart: dateStartInput.value,
            dateEnd: dateEndInput.value,
            time: document.getElementById('pickup_time').value,
            passengers: document.getElementById('passengers').value,
            location: document.getElementById('location').value,
            waNumber: document.getElementById('waNumber').value
        };

        let dateInfo = `on *${data.dateStart}*`;
        if (data.service === 'Custom Tour' && data.dateEnd) {
            dateInfo = `from *${data.dateStart}* to *${data.dateEnd}*`;
        }

        const text = 
            `*Reservation Request for Twins Transport Bali*%0A%0A` +
            `Hello Twins Transport!%0A%0A` +
            `My name is *${data.name}*, and I'm interested in booking the *${data.service}* for *${data.passengers} person(s)*.%0A%0A` +
            `I'm planning the trip ${dateInfo}.%0A%0A` +
            `I would like to be picked up at *${data.time} WITA* from *${data.location}*.%0A%0A` +
            `For coordination, you can reach me at *${data.phone}* or via email at *${data.email}*.%0A%0A` +
            `Could you please confirm your availability and the price for this request? Thank you!%0A%0A` +
            `_Sent via twinstrans.com_`;

        window.open(`https://wa.me/${data.waNumber}?text=${text}`, '_blank');
    });
});