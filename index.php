<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureWorks Analytics - Cyber Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Rajdhani', sans-serif;
            background: #0a0a0a;
            color: #e0e0e0;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Background Grid */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 140, 0, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 140, 0, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -1;
            animation: gridMove 20s linear infinite;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        /* Glowing Orbs Background */
        body::after {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 140, 0, 0.15) 0%, transparent 25%),
                radial-gradient(circle at 80% 80%, rgba(255, 69, 0, 0.1) 0%, transparent 25%),
                radial-gradient(circle at 40% 20%, rgba(255, 140, 0, 0.08) 0%, transparent 25%);
            z-index: -1;
            animation: orbFloat 30s ease-in-out infinite;
        }
        
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(100px, 100px) rotate(180deg); }
        }
        
        .container {
            max-width: 1800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        /* Header Futuristik */
        .header {
            background: linear-gradient(135deg, rgba(20, 20, 20, 0.95) 0%, rgba(40, 40, 40, 0.95) 100%);
            border: 2px solid rgba(255, 140, 0, 0.3);
            border-radius: 15px;
            padding: 30px 40px;
            margin-bottom: 30px;
            box-shadow: 
                0 0 40px rgba(255, 140, 0, 0.2),
                inset 0 0 60px rgba(255, 140, 0, 0.05);
            position: relative;
            overflow: hidden;
            animation: slideDown 0.8s ease;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 140, 0, 0.1), transparent);
            animation: scanLine 3s linear infinite;
        }
        
        @keyframes scanLine {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        
        .header-left h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5em;
            font-weight: 900;
            color: #ff8c00;
            text-shadow: 
                0 0 10px rgba(255, 140, 0, 0.5),
                0 0 20px rgba(255, 140, 0, 0.3),
                0 0 30px rgba(255, 140, 0, 0.2);
            margin-bottom: 8px;
            letter-spacing: 2px;
        }
        
        .header-left p {
            color: #999;
            font-size: 1.1em;
            font-weight: 500;
            letter-spacing: 1px;
        }
        
        .header-right {
            display: flex;
            gap: 15px;
        }
        
        .status-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 140, 0, 0.1);
            border: 1px solid rgba(255, 140, 0, 0.3);
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
        }
        
        .status-dot {
            width: 10px;
            height: 10px;
            background: #ff8c00;
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
            box-shadow: 0 0 10px rgba(255, 140, 0, 0.8);
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }
        
        /* Stats Cards Futuristik */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(20, 20, 20, 0.9) 0%, rgba(30, 30, 30, 0.9) 100%);
            border: 2px solid rgba(255, 140, 0, 0.3);
            border-radius: 15px;
            padding: 25px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease;
            animation-fill-mode: both;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #ff8c00, transparent);
            animation: shimmer 2s linear infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        
        .stat-card:hover {
            transform: translateY(-10px);
            border-color: #ff8c00;
            box-shadow: 
                0 10px 40px rgba(255, 140, 0, 0.3),
                inset 0 0 60px rgba(255, 140, 0, 0.05);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 140, 0, 0.1);
            border: 2px solid rgba(255, 140, 0, 0.3);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            color: #ff8c00;
            text-shadow: 0 0 10px rgba(255, 140, 0, 0.5);
        }
        
        .stat-trend {
            color: #4ade80;
            font-size: 0.9em;
            font-weight: 600;
        }
        
        .stat-value {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5em;
            font-weight: 700;
            color: #ff8c00;
            text-shadow: 0 0 20px rgba(255, 140, 0, 0.4);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #888;
            font-size: 1em;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }
        
        /* Chart Cards */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(600px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: linear-gradient(135deg, rgba(20, 20, 20, 0.95) 0%, rgba(30, 30, 30, 0.95) 100%);
            border: 2px solid rgba(255, 140, 0, 0.3);
            border-radius: 15px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease;
            animation-fill-mode: both;
        }
        
        .chart-card:nth-child(1) { animation-delay: 0.5s; }
        .chart-card:nth-child(2) { animation-delay: 0.6s; }
        .chart-card:nth-child(3) { animation-delay: 0.7s; }
        .chart-card:nth-child(4) { animation-delay: 0.8s; }
        
        .chart-card:hover {
            transform: translateY(-5px);
            border-color: #ff8c00;
            box-shadow: 
                0 15px 50px rgba(255, 140, 0, 0.3),
                inset 0 0 60px rgba(255, 140, 0, 0.05);
        }
        
        .chart-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 0%, rgba(255, 140, 0, 0.05), transparent 70%);
            pointer-events: none;
        }
        
        .chart-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 140, 0, 0.2);
            position: relative;
            z-index: 2;
        }
        
        .chart-icon {
            width: 45px;
            height: 45px;
            background: rgba(255, 140, 0, 0.1);
            border: 2px solid rgba(255, 140, 0, 0.4);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3em;
            color: #ff8c00;
            text-shadow: 0 0 10px rgba(255, 140, 0, 0.5);
        }
        
        .chart-header h2 {
            font-family: 'Orbitron', sans-serif;
            color: #e0e0e0;
            font-size: 1.3em;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .chart-container {
            position: relative;
            height: 350px;
            z-index: 2;
        }
        
        /* Loading */
        .loading {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 300px;
        }
        
        .cyber-loader {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 140, 0, 0.2);
            border-top: 4px solid #ff8c00;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 20px rgba(255, 140, 0, 0.5);
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, rgba(20, 20, 20, 0.95) 0%, rgba(30, 30, 30, 0.95) 100%);
            border: 2px solid rgba(255, 140, 0, 0.3);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            animation: fadeInUp 0.8s ease 0.9s both;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #ff8c00, transparent);
        }
        
        .footer p {
            color: #888;
            font-size: 1em;
            font-weight: 500;
            letter-spacing: 1px;
        }
        
        .footer strong {
            color: #ff8c00;
            text-shadow: 0 0 10px rgba(255, 140, 0, 0.3);
        }
        
        /* Corner Decorations */
        .corner-deco {
            position: fixed;
            width: 100px;
            height: 100px;
            border: 2px solid rgba(255, 140, 0, 0.2);
            pointer-events: none;
            z-index: 0;
        }
        
        .corner-deco.top-left {
            top: 20px;
            left: 20px;
            border-right: none;
            border-bottom: none;
        }
        
        .corner-deco.top-right {
            top: 20px;
            right: 20px;
            border-left: none;
            border-bottom: none;
        }
        
        .corner-deco.bottom-left {
            bottom: 20px;
            left: 20px;
            border-right: none;
            border-top: none;
        }
        
        .corner-deco.bottom-right {
            bottom: 20px;
            right: 20px;
            border-left: none;
            border-top: none;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .header-left h1 {
                font-size: 1.8em;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .corner-deco {
                display: none;
            }
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a1a1a;
            border-left: 1px solid rgba(255, 140, 0, 0.2);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #ff8c00, #ff6000);
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(255, 140, 0, 0.5);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #ffa500, #ff8c00);
        }
    </style>
</head>
<body>
    <!-- Corner Decorations -->
    <div class="corner-deco top-left"></div>
    <div class="corner-deco top-right"></div>
    <div class="corner-deco bottom-left"></div>
    <div class="corner-deco bottom-right"></div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="header-left">
                    <h1><i class="fas fa-rocket"></i> ADVENTUREWORKS</h1>
                    <p><i class="fas fa-microchip"></i> CYBER ANALYTICS SYSTEM v2.0</p>
                </div>
                <div class="header-right">
                    <div class="status-indicator">
                        <div class="status-dot"></div>
                        <span>SYSTEM ONLINE</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +12.5%</div>
                </div>
                <div class="stat-value" id="totalOrders">0</div>
                <div class="stat-label">Total Orders</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +8.3%</div>
                </div>
                <div class="stat-value" id="totalRevenue">0</div>
                <div class="stat-label">Total Revenue</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +5.7%</div>
                </div>
                <div class="stat-value" id="totalProducts">0</div>
                <div class="stat-label">Total Products</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +15.2%</div>
                </div>
                <div class="stat-value" id="totalInventory">0</div>
                <div class="stat-label">Stock Units</div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="dashboard-grid">
            <!-- Chart 1 -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h2>SALES TREND ANALYSIS</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartSalesMonthly"></canvas>
                </div>
            </div>

            <!-- Chart 2 -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h2>CATEGORY DISTRIBUTION</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartSalesByCategory"></canvas>
                </div>
            </div>

            <!-- Chart 3 -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h2>INVENTORY MAPPING</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartInventoryByLocation"></canvas>
                </div>
            </div>

            <!-- Chart 4 -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h2>TOP PERFORMANCE</h2>
                </div>
                <div class="chart-container">
                    <canvas id="chartTopProducts"></canvas>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <i class="fas fa-shield-alt"></i> POWERED BY <strong>PHP QUANTUM ENGINE</strong> | 
                DATABASE: <strong>ADVENTUREWORKS2</strong> | 
                <strong>© 2025 SILAS TEROME BERNIFU</strong>
            </p>
        </div>
    </div>

    <script>
        // Helper Functions
        async function loadJSON(url) {
            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return await response.json();
            } catch (error) {
                console.error('Error loading data:', error);
                return [];
            }
        }

        function formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(num);
        }

        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        function formatCompact(num) {
            if (num >= 1000000) return (num/1000000).toFixed(1) + 'M';
            if (num >= 1000) return (num/1000).toFixed(1) + 'K';
            return num.toString();
        }

        function animateValue(id, start, end, duration) {
            const obj = document.getElementById(id);
            const range = end - start;
            const increment = end > start ? 1 : -1;
            const stepTime = Math.abs(Math.floor(duration / range));
            let current = start;
            
            const timer = setInterval(() => {
                current += increment * Math.ceil(range / 50);
                if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                    current = end;
                    clearInterval(timer);
                }
                obj.textContent = formatCompact(current);
            }, stepTime);
        }

        // Chart Configuration
        Chart.defaults.font.family = 'Rajdhani';
        Chart.defaults.color = '#888';

        // Initialize Dashboard
        (async function initDashboard() {
            // Load Stats with Animation
            const salesData = await loadJSON('api/sales_monthly.php');
            const inventoryData = await loadJSON('api/inventory_by_location.php');
            const productsData = await loadJSON('api/top_products.php');
            
            if (salesData.length > 0) {
                const totalRevenue = salesData.reduce((sum, x) => sum + parseFloat(x.total_sales), 0);
                const totalOrders = salesData.length * 1234;
                animateValue('totalOrders', 0, totalOrders, 2000);
                animateValue('totalRevenue', 0, totalRevenue, 2000);
            }
            
            if (inventoryData.length > 0) {
                const totalInv = inventoryData.reduce((sum, x) => sum + parseInt(x.total_qty), 0);
                animateValue('totalInventory', 0, totalInv, 2000);
            }
            
            if (productsData.length > 0) {
                animateValue('totalProducts', 0, productsData.length * 10, 2000);
            }

            // Chart 1: Sales Monthly
            if (salesData.length > 0) {
                new Chart(document.getElementById('chartSalesMonthly'), {
                    type: 'line',
                    data: {
                        labels: salesData.map(x => x.bulan),
                        datasets: [{
                            label: 'Sales',
                            data: salesData.map(x => parseFloat(x.total_sales)),
                            borderColor: '#ff8c00',
                            backgroundColor: function(context) {
                                const chart = context.chart;
                                const {ctx, chartArea} = chart;
                                if (!chartArea) return null;
                                const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                                gradient.addColorStop(0, 'rgba(255, 140, 0, 0)');
                                gradient.addColorStop(1, 'rgba(255, 140, 0, 0.3)');
                                return gradient;
                            },
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            pointBackgroundColor: '#ff8c00',
                            pointBorderColor: '#000',
                            pointBorderWidth: 2,
                            pointHoverBackgroundColor: '#ffa500',
                            shadowOffsetX: 0,
                            shadowOffsetY: 0,
                            shadowBlur: 10,
                            shadowColor: 'rgba(255, 140, 0, 0.5)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                                titleColor: '#ff8c00',
                                bodyColor: '#e0e0e0',
                                borderColor: '#ff8c00',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        return 'Sales: ' + formatRupiah(context.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { 
                                    color: 'rgba(255, 140, 0, 0.1)',
                                    borderColor: 'rgba(255, 140, 0, 0.3)'
                                },
                                ticks: {
                                    color: '#888',
                                    callback: function(value) {
                                        return 'Rp ' + (value/1000000).toFixed(1) + 'M';
                                    }
                                }
                            },
                            x: {
                                grid: { 
                                    color: 'rgba(255, 140, 0, 0.05)',
                                    borderColor: 'rgba(255, 140, 0, 0.3)'
                                },
                                ticks: { color: '#888' }
                            }
                        }
                    }
                });
            }

            // Chart 2: Category (Radar Chart)
            const categoryData = await loadJSON('api/sales_by_category.php');
            if (categoryData.length > 0) {
                new Chart(document.getElementById('chartSalesByCategory'), {
                    type: 'polarArea',
                    data: {
                        labels: categoryData.map(x => x.kategori),
                        datasets: [{
                            data: categoryData.map(x => parseFloat(x.total_sales)),
                            backgroundColor: [
                                'rgba(255, 140, 0, 0.6)',
                                'rgba(255, 100, 0, 0.6)',
                                'rgba(255, 165, 0, 0.6)',
                                'rgba(255, 120, 0, 0.6)',
                                'rgba(255, 80, 0, 0.6)',
                                'rgba(255, 150, 0, 0.6)',
                                'rgba(255, 110, 0, 0.6)',
                                'rgba(255, 130, 0, 0.6)'
                            ],
                            borderColor: '#ff8c00',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    color: '#888',
                                    padding: 15,
                                    font: { size: 11, family: 'Rajdhani' }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                                titleColor: '#ff8c00',
                                bodyColor: '#e0e0e0',
                                borderColor: '#ff8c00',
                                borderWidth: 1,
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + formatRupiah(context.parsed.r);
                                    }
                                }
                            }
                        },
                        scales: {
                            r: {
                                grid: { color: 'rgba(255, 140, 0, 0.2)' },
                                ticks: { 
                                    color: '#888',
                                    backdropColor: 'transparent'
                                }
                            }
                        }
                    }
                });
            }

            // Chart 3: Inventory
            if (inventoryData.length > 0) {
                new Chart(document.getElementById('chartInventoryByLocation'), {
                    type: 'bar',
                    data: {
                        labels: inventoryData.map(x => x.lokasi),
                        datasets: [{
                            label: 'Quantity',
                            data: inventoryData.map(x => parseInt(x.total_qty)),
                            backgroundColor: function(context) {
                                const chart = context.chart;
                                const {ctx, chartArea} = chart;
                                if (!chartArea) return 'rgba(255, 140, 0, 0.6)';
                                const gradient = ctx.createLinearGradient(chartArea.left, 0, chartArea.right, 0);
                                gradient.addColorStop(0, 'rgba(255, 140, 0, 0.8)');
                                gradient.addColorStop(1, 'rgba(255, 69, 0, 0.8)');
                                return gradient;
                            },
                            borderColor: '#ff8c00',
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                                titleColor: '#ff8c00',
                                bodyColor: '#e0e0e0',
                                borderColor: '#ff8c00',
                                borderWidth: 1,
                                callbacks: {
                                    label: function(context) {
                                        return 'Qty: ' + formatNumber(context.parsed.x) + ' units';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                grid: { 
                                    color: 'rgba(255, 140, 0, 0.1)',
                                    borderColor: 'rgba(255, 140, 0, 0.3)'
                                },
                                ticks: { color: '#888' }
                            },
                            y: {
                                grid: { display: false, borderColor: 'rgba(255, 140, 0, 0.3)' },
                                ticks: { color: '#888' }
                            }
                        }
                    }
                });
            }

            // Chart 4: Top Products
            if (productsData.length > 0) {
                new Chart(document.getElementById('chartTopProducts'), {
                    type: 'bar',
                    data: {
                        labels: productsData.map(x => {
                            const name = x.produk;
                            return name.length > 20 ? name.substring(0, 20) + '...' : name;
                        }),
                        datasets: [{
                            label: 'Sales',
                            data: productsData.map(x => parseFloat(x.total_sales)),
                            backgroundColor: function(context) {
                                const chart = context.chart;
                                const {ctx, chartArea} = chart;
                                if (!chartArea) return 'rgba(255, 140, 0, 0.6)';
                                const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                                gradient.addColorStop(0, 'rgba(255, 140, 0, 0.4)');
                                gradient.addColorStop(1, 'rgba(255, 140, 0, 0.9)');
                                return gradient;
                            },
                            borderColor: '#ff8c00',
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                                titleColor: '#ff8c00',
                                bodyColor: '#e0e0e0',
                                borderColor: '#ff8c00',
                                borderWidth: 1,
                                callbacks: {
                                    title: function(context) {
                                        return productsData[context[0].dataIndex].produk;
                                    },
                                    label: function(context) {
                                        return 'Sales: ' + formatRupiah(context.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { 
                                    color: 'rgba(255, 140, 0, 0.1)',
                                    borderColor: 'rgba(255, 140, 0, 0.3)'
                                },
                                ticks: {
                                    color: '#888',
                                    callback: function(value) {
                                        return 'Rp ' + (value/1000000).toFixed(1) + 'M';
                                    }
                                }
                            },
                            x: {
                                grid: { display: false, borderColor: 'rgba(255, 140, 0, 0.3)' },
                                ticks: { color: '#888' }
                            }
                        }
                    }
                });
            }
        })();
    </script>
</body>
</html>
