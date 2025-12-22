import './bootstrap';
import Alpine from 'alpinejs';

import { Chart, registerables } from 'chart.js';
Chart.register(...registerables); 


window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    
    const ctx = document.getElementById('grafikSampahMasuk');

    if (ctx) {
        console.log("Canvas 'grafikSampahMasuk' ditemukan. Memulai chart...");

        try {
            const labels = JSON.parse(ctx.dataset.labels);
            const values = JSON.parse(ctx.dataset.values);

            console.log("Data Labels:", labels);
            console.log("Data Values:", values);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                  labels: labels,
                  datasets: [{
                    label: 'Berat Sampah Masuk (Kg)',
                    data: values,
                    fill: true,
                    borderColor: 'rgb(22, 163, 74)',
                    backgroundColor: 'rgba(22, 163, 74, 0.2)',
                    tension: 0.1
                  }]
                },
                options: {
                  responsive: true,
                  maintainAspectRatio: false,
                  scales: {
                    y: {
                      beginAtZero: true,
                      title: { display: true, text: 'Kilogram (Kg)' }
                    },
                    x: {
                       title: { display: true, text: 'Bulan' }
                    }
                  },
                  plugins: {
                      legend: { display: true, position: 'top' },
                      tooltip: { enabled: true }
                  }
                }
            });
            console.log("Chart.js berhasil diinisialisasi.");

        } catch (e) {
            console.error("Gagal membuat chart:", e);
        }
    }
});