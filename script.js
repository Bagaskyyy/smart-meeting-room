// ============ KONFIGURASI ============
const API_BASE = "";
let realtimeChart;
let currentLimit = 25;
let chartDataLimit = 30; // Default untuk desktop

// ============ CEK UKURAN LAYAR ============
function checkScreenSize() {
    const width = window.innerWidth;
    if (width <= 768) {
        chartDataLimit = 10; // HP: 10 data
        console.log('📱 Mode HP - Grafik menampilkan 10 data');
    } else {
        chartDataLimit = 30; // Desktop: 30 data
        console.log('💻 Mode Desktop - Grafik menampilkan 30 data');
    }
    updateChart(); // Refresh grafik dengan limit baru
}

// ============ INIT CHART ============
function initChart() {
    const ctx = document.getElementById('realtimeChart').getContext('2d');
    
    if (realtimeChart) {
        realtimeChart.destroy();
    }
    
    realtimeChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'Suhu (°C)',
                    data: [],
                    borderColor: '#00f0ff',
                    backgroundColor: 'rgba(0, 240, 255, 0.05)',
                    borderWidth: 2.5,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#00f0ff',
                    pointBorderColor: '#00f0ff'
                },
                {
                    label: 'Kelembaban (%)',
                    data: [],
                    borderColor: '#ff66c0',
                    backgroundColor: 'rgba(255, 102, 192, 0.05)',
                    borderWidth: 2.5,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#ff66c0',
                    pointBorderColor: '#ff66c0'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(10, 20, 40, 0.9)',
                    titleColor: '#00f0ff',
                    bodyColor: '#fff',
                    borderColor: '#00f0ff',
                    borderWidth: 1
                }
            },
            scales: {
                x: {
                    ticks: { color: '#888', maxRotation: 45, autoSkip: true, maxTicksLimit: 6 },
                    grid: { display: false }
                },
                y: {
                    min: 0, max: 80,
                    ticks: {
                        stepSize: 10, color: '#888',
                        callback: function(val) {
                            if (val === 0) return '0';
                            if (val === 10) return '10';
                            if (val === 20) return '20';
                            if (val === 30) return '30';
                            if (val === 40) return '40';
                            if (val === 50) return '50';
                            if (val === 60) return '60';
                            if (val === 70) return '70';
                            if (val === 80) return '80';
                            return val;
                        }
                    },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                }
            }
        }
    });
}

// ============ UPDATE GRAFIK (Responsive Limit) ============
async function updateChart() {
    try {
        // Gunakan limit sesuai ukuran layar
        const response = await fetch(`get_latest.php?limit=${chartDataLimit}`);
        const result = await response.json();
        
        if (result.status === 'success' && result.data) {
            let dataArray = Array.isArray(result.data) ? result.data : [result.data];
            dataArray = [...dataArray].reverse();
            
            const labels = dataArray.map(item => {
                const d = new Date(item.waktu);
                return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            });
            
            realtimeChart.data.labels = labels;
            realtimeChart.data.datasets[0].data = dataArray.map(d => d.suhu);
            realtimeChart.data.datasets[1].data = dataArray.map(d => d.kelembaban);
            realtimeChart.update();
            
            console.log(`📊 Grafik: ${dataArray.length} data (${chartDataLimit} limit)`);
        }
    } catch (error) {
        console.error('Error updateChart:', error);
    }
}

// ============ CEK KONEKSI ============
async function checkConnection() {
    const statusEl = document.getElementById('dbStatusText');
    try {
        const response = await fetch(`get_latest.php`);
        if (response.ok) {
            statusEl.innerHTML = 'Database Terhubung';
            statusEl.style.color = '#00ffaa';
        } else {
            throw new Error('Gagal');
        }
    } catch (error) {
        statusEl.innerHTML = 'Gagal Terhubung';
        statusEl.style.color = '#ff3838';
    }
}

// ============ LOAD DATA TERBARU ============
async function loadLatestData() {
    try {
        const response = await fetch(`get_latest.php`);
        const result = await response.json();
        
        if (result.status === 'success') {
            const data = result.data;
            
            document.getElementById('currentTemp').textContent = data.suhu.toFixed(1);
            document.getElementById('currentHum').textContent = data.kelembaban.toFixed(0);
            document.getElementById('totalOrang').textContent = data.total_orang || 0;
            
            const peopleCard = document.getElementById('peopleCard');
            if (data.total_orang > 7) {
                peopleCard.classList.add('warning');
            } else {
                peopleCard.classList.remove('warning');
            }
            
            const relayEl = document.getElementById('relayStatus');
            if (data.relay === 1) {
                relayEl.innerHTML = 'NYALA';
                relayEl.style.color = '#ff3838';
            } else {
                relayEl.innerHTML = 'MATI';
                relayEl.style.color = '#00ffaa';
            }
            
            // ASAP
            const asapStatusEl = document.getElementById('asapStatus');
            const asapValueEl = document.getElementById('asapValue');
            const asapCard = document.getElementById('asapCard');
            
            if (data.asap_status === 1) {
                asapStatusEl.innerHTML = 'TERDETEKSI <i class="fa-solid fa-triangle-exclamation"></i>';
                asapStatusEl.style.color = '#ff3838';
                asapCard.classList.add('asap-danger');
            } else {
                asapStatusEl.innerHTML = 'NORMAL <i class="fa-regular fa-circle-check"></i>';
                asapStatusEl.style.color = '#00ffaa';
                asapCard.classList.remove('asap-danger');
            }
            asapValueEl.innerHTML = `Nilai: ${data.asap_value || 0}`;
            
            // BUZZER
            const buzzerStatusEl = document.getElementById('buzzerStatus');
            const buzzerCard = document.getElementById('buzzerCard');
            if (data.asap_status === 1) {
                buzzerStatusEl.innerHTML = 'BERBUNYI <i class="fa-solid fa-bell"></i>';
                buzzerStatusEl.style.color = '#ff3838';
                buzzerCard.classList.add('asap-danger');
            } else {
                buzzerStatusEl.innerHTML = 'DIAM <i class="fa-solid fa-volume-xmark"></i>';
                buzzerStatusEl.style.color = '#00ffaa';
                buzzerCard.classList.remove('asap-danger');
            }
            
            const updateTime = new Date(data.last_update).toLocaleTimeString('id-ID');
            document.getElementById('lastUpdateNav').textContent = updateTime;
        }
    } catch (error) {
        console.error('Error loadLatestData:', error);
    }
}

// ============ LOAD STATUS LAMPU ============
async function loadLampStatus() {
    try {
        const response = await fetch(`get_lamp_status.php`);
        const result = await response.json();
        
        if (result.status === 'success') {
            const lamps = result.data;
            
            for (let i = 1; i <= 3; i++) {
                const card = document.getElementById(`lamp${i}Card`);
                const status = document.getElementById(`lamp${i}Status`);
                if (lamps[`lamp${i}`] === 1) {
                    card.classList.add('on');
                    status.innerHTML = 'NYALA';
                    status.style.color = '#00ffaa';
                } else {
                    card.classList.remove('on');
                    status.innerHTML = 'MATI';
                    status.style.color = 'rgba(255,255,255,0.3)';
                }
            }
        }
    } catch (error) {
        console.error('Error loadLampStatus:', error);
    }
}

// ============ KONTROL LAMPU ============
async function controlLamp(lamp, state) {
    try {
        const response = await fetch(`set_lamp.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ lamp: lamp, state: state })
        });
        
        const result = await response.json();
        if (result.status === 'success') {
            await loadLampStatus();
            showNotification(result.message);
        } else {
            showNotification('Gagal kontrol lampu!', 'error');
        }
    } catch (error) {
        console.error('Error controlLamp:', error);
        showNotification('Gagal kontrol lampu!', 'error');
    }
}

// ============ NOTIFIKASI ============
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed; bottom: 20px; right: 20px;
        background: ${type === 'success' ? '#00ffaa' : '#ff3838'};
        color: #060919; padding: 10px 20px; border-radius: 12px;
        font-size: 12px; font-weight: 600; z-index: 1000;
        animation: fadeIn 0.3s ease;
    `;
    document.body.appendChild(notification);
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 2000);
}

// ============ LOAD TABLE ============
async function loadTableData() {
    try {
        const limit = parseInt(document.getElementById('limitSelect').value);
        const response = await fetch(`get_latest.php?limit=${limit}`);
        const result = await response.json();
        const tbody = document.getElementById('tableBody');
        
        if (result.status === 'success' && result.data) {
            let data = Array.isArray(result.data) ? result.data : [result.data];
            if (!data.length || !data[0].id) {
                tbody.innerHTML = '<td><td colspan="7">Belum ada data</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(item => `
                <tr>
                    <td>${item.id}</td>
                    <td>${item.suhu.toFixed(1)} °C</td>
                    <td>${item.kelembaban.toFixed(0)} %</td>
                    <td class="${item.relay === 1 ? 'relay-on' : 'relay-off'}">${item.relay === 1 ? 'NYALA' : 'MATI'}</td>
                    <td>${item.total_orang || 0} orang</td>
                    <td>${item.asap_value || 0}</td>
                    <td>${new Date(item.waktu).toLocaleString('id-ID')}</td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="7">Belum ada data</td></tr>';
        }
    } catch (error) {
        console.error('Error loadTableData:', error);
        document.getElementById('tableBody').innerHTML = '<tr><td colspan="7">Error loading data</td></tr>';
    }
}

function changeLimit() { loadTableData(); }

// ============ LOAD ALL ============
async function loadAllData() {
    await loadLatestData();
    await loadLampStatus();
    await updateChart();
    await loadTableData();
}

// ============ AUTO REFRESH ============
function startAutoRefresh() {
    setInterval(() => {
        loadLatestData();
        loadTableData();
        loadLampStatus();
        updateChart();
    }, 5000);
}

// ============ RESIZE HANDLER ============
window.addEventListener('resize', () => {
    checkScreenSize();
});

// ============ ANIMASI ============
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);

// ============ INIT ============
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 SMART MEETING ROOM Dashboard Started');
    console.log('🔔 Buzzer OTOMATIS - mengikuti sensor asap');
    
    initChart();
    checkScreenSize(); // Cek ukuran layar pertama kali
    checkConnection();
    loadAllData();
    startAutoRefresh();
});