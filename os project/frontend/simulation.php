<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CPU Scheduling Simulator — Professional</title>

    <!-- Bootstrap, Fonts, Icons, AOS -->
    <!-- Bootstrap, Fonts, Icons, AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #fff;
        min-height: 100vh;
        padding: 20px;
        position: relative;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* background:
            radial-gradient(circle at 20% 50%, rgba(56, 189, 248, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(14, 165, 233, 0.3) 0%, transparent 50%); */
        pointer-events: none;
        z-index: 0;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.98);
        border-radius: 25px;
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        position: relative;
        z-index: 1;
        backdrop-filter: blur(10px);
    }

    .header {
        /* background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); */
        background: #0ea5a3 !important;
        color: white;
        padding: 50px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: moveGrid 20s linear infinite;
    }

    @keyframes moveGrid {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(50px, 50px);
        }
    }

    .header h1 {
        font-size: 3rem;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 1;
        animation: fadeInDown 0.8s ease-out;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header p {
        font-size: 1.2rem;
        opacity: 0.95;
        position: relative;
        z-index: 1;
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .content {
        padding: 40px;
    }

    .input-section {
        /* background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%); */
        background: #03716f2a;
        padding: 35px;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 8px 25px rgba(14, 165, 233, 0.15);
        border: 2px solid #03716fff;
        animation: slideIn 0.6s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        color: #03716fff;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-group input,
    .form-group select {
        padding: 12px;
        border: 2px solid #1d999734;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
        background: white;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #0ea5a3;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }

    .button-group {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }

    button {
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-add {
        background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
        color: white;
        flex: 1;
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
    }

    .btn-run {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        flex: 1;
    }

    .btn-run:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .btn-clear {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 12px 25px;
    }

    .btn-clear:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }

    .process-list {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-top: 20px;
        border: 2px solid #0ea5a3;
    }

    .process-item {
        background: #0ea5a31c;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-left: 4px solid #0ea5a3;
        transition: all 0.3s;
    }

    .process-item:hover {
        background: #e0f2fe;
        transform: translateX(5px);
    }

    .process-item button {
        background: #ef4444;
        color: white;
        padding: 8px 15px;
        font-size: 0.9rem;
    }

    .results-section {
        display: none;
    }

    .results-section.active {
        display: block;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #0ea5a3;
        color: white;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(14, 165, 163, 0.58);
        transition: all 0.4s;
        animation: popIn 0.5s ease-out;
    }

    @keyframes popIn {
        0% {
            opacity: 0;
            transform: scale(0.8);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 15px 40px rgba(14, 165, 233, 0.5);
    }

    .stat-card h3 {
        font-size: 0.9rem;
        margin-bottom: 10px;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-card .value {
        font-size: 2.5rem;
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    thead {
        background: #0ea5a3;
        color: white;
    }

    th,
    td {
        padding: 15px;
        text-align: center;
    }

    th {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
    }

    tbody tr {
        border-bottom: 1px solid #e0f2fe;
        transition: all 0.3s;
    }

    tbody tr:hover {
        background: #f0f9ff;
        transform: scale(1.01);
    }

    .gantt-chart {
        background: white;
        padding: 30px;
        border-radius: 15px;
        margin-top: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .gantt-chart h2 {
        color: #0a8e8cff;
        margin-bottom: 20px;
        text-align: center;
    }

    .gantt-container {
        display: flex;
        gap: 2px;
        height: 80px;
        background: #f0f9ff;
        padding: 20px;
        border-radius: 10px;
        overflow-x: auto;
    }

    .gantt-block {
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        border-radius: 5px;
        position: relative;
        min-width: 60px;
        transition: all 0.3s;
    }

    .gantt-block:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .gantt-block span {
        font-size: 0.9rem;
    }

    .time-labels {
        display: flex;
        gap: 2px;
        padding: 5px 20px;
        margin-top: 5px;
    }

    .time-label {
        min-width: 60px;
        text-align: center;
        font-size: 0.85rem;
        color: #0c4a6e;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .header h1 {
            font-size: 1.8rem;
        }

        .content {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .button-group {
            flex-direction: column;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        table {
            font-size: 0.9rem;
        }

        th,
        td {
            padding: 10px;
        }
    }

    .error {
        color: #dc2626;
        font-size: 0.9rem;
        margin-top: 5px;
    }

    .section-title {
        color: #025453ff;
        font-size: 1.5rem;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 3px solid #03716fba;
    }
</style>

<body>
    <div class="container">
        <div class="header">
            <h1>⚡ CPU Scheduling Simulator</h1>
            <p>Visualize and Compare FCFS, SJF, and Round Robin Algorithms</p>
        </div>

        <div class="content">
            <div class="input-section">
                <h2 class="section-title">Process Configuration</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Process ID</label>
                        <input type="text" id="processId" placeholder="P1">
                    </div>
                    <div class="form-group">
                        <label>Arrival Time</label>
                        <input type="number" id="arrivalTime" min="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Burst Time</label>
                        <input type="number" id="burstTime" min="1" placeholder="5">
                    </div>
                    <div class="form-group">
                        <label>Algorithm</label>
                        <select id="algorithm">
                            <option value="fcfs">First Come First Serve</option>
                            <option value="sjf">Shortest Job First</option>
                            <option value="rr">Round Robin</option>
                        </select>
                    </div>
                    <div class="form-group" id="quantumGroup" style="display: none;">
                        <label>Time Quantum</label>
                        <input type="number" id="timeQuantum" min="1" placeholder="2" value="2">
                    </div>
                </div>
                <div class="button-group">
                    <button class="btn-add" onclick="addProcess()">➕ Add Process</button>
                    <button class="btn-run" onclick="runSimulation()">▶ Run Simulation</button>
                    <button class="btn-clear" onclick="clearAll()">🗑 Clear All</button>
                </div>
                <div id="processList" class="process-list" style="display: none;"></div>
            </div>

            <div class="results-section" id="results">
                <h2 class="section-title">Simulation Results</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Average Waiting Time</h3>
                        <div class="value" id="avgWT">0.00</div>
                    </div>
                    <div class="stat-card">
                        <h3>Average Turnaround Time</h3>
                        <div class="value" id="avgTAT">0.00</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Process ID</th>
                            <th>Arrival Time</th>
                            <th>Burst Time</th>
                            <th>Completion Time</th>
                            <th>Turnaround Time</th>
                            <th>Waiting Time</th>
                        </tr>
                    </thead>
                    <tbody id="resultsTable"></tbody>
                </table>

                <!-- HTML me Gantt chart canvas add karein (jahan aap line graph dekhna chahte hain) -->
                <div class="gantt-chart">
                    <h2>📊 Gantt Chart</h2>
                    <!-- Purana box style chart -->
                    <div class="gantt-container" id="ganttChart"></div>
                    <div class="time-labels" id="timeLabels"></div>

                    <!-- Naya graph chart -->
                    <canvas id="ganttGraph" style="max-height:200px; margin-top:20px;"></canvas>
                </div>

            </div>
        </div>
    </div>
    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        let processes = [];
        const colors = ['#0ea5e9', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#ef4444', '#06b6d4', '#6366f1'];

        document.getElementById('algorithm').addEventListener('change', function() {
            document.getElementById('quantumGroup').style.display =
                this.value === 'rr' ? 'block' : 'none';
        });

        function addProcess() {
            const pid = document.getElementById('processId').value.trim() || `P${processes.length + 1}`;
            const at = parseInt(document.getElementById('arrivalTime').value) || 0;
            const bt = parseInt(document.getElementById('burstTime').value);

            if (!bt || bt < 1) {
                alert('Please enter valid burst time (minimum 1)');
                return;
            }

            if (at < 0) {
                alert('Arrival time cannot be negative');
                return;
            }

            processes.push({
                id: pid,
                arrivalTime: at,
                burstTime: bt,
                remainingTime: bt,
                color: colors[processes.length % colors.length]
            });

            updateProcessList();
            clearInputs();
        }

        function updateProcessList() {
            const list = document.getElementById('processList');
            if (processes.length === 0) {
                list.style.display = 'none';
                return;
            }

            list.style.display = 'block';
            list.innerHTML = '<h3 style="color: #0ea5a3; margin-bottom: 15px;">Added Processes:</h3>';
            processes.forEach((p, idx) => {
                list.innerHTML += `
            <div class="process-item">
                <span><strong>${p.id}</strong> - AT: ${p.arrivalTime}, BT: ${p.burstTime}</span>
                <button onclick="removeProcess(${idx})">Remove</button>
            </div>
        `;
            });
        }

        function removeProcess(idx) {
            processes.splice(idx, 1);
            updateProcessList();
        }

        function clearInputs() {
            document.getElementById('processId').value = '';
            document.getElementById('arrivalTime').value = '';
            document.getElementById('burstTime').value = '';
        }

        function clearAll() {
            processes = [];
            updateProcessList();
            document.getElementById('results').classList.remove('active');
        }

        function runSimulation() {
            if (processes.length === 0) {
                alert('Please add at least one process');
                return;
            }

            const algo = document.getElementById('algorithm').value;
            let results, gantt;

            if (algo === 'fcfs') {
                [results, gantt] = fcfs();
            } else if (algo === 'sjf') {
                [results, gantt] = sjf();
            } else {
                const quantum = parseInt(document.getElementById('timeQuantum').value) || 2;
                [results, gantt] = roundRobin(quantum);
            }

            displayResults(results, gantt);
        }

        function fcfs() {
            const sorted = [...processes].sort((a, b) => a.arrivalTime - b.arrivalTime);
            const results = [];
            const gantt = [];
            let time = 0;

            sorted.forEach(p => {
                if (time < p.arrivalTime) time = p.arrivalTime;
                const ct = time + p.burstTime;
                const tat = ct - p.arrivalTime;
                const wt = tat - p.burstTime;

                results.push({
                    ...p,
                    completionTime: ct,
                    turnaroundTime: tat,
                    waitingTime: wt
                });
                gantt.push({
                    id: p.id,
                    start: time,
                    end: ct,
                    color: p.color
                });
                time = ct;
            });

            return [results, gantt];
        }

        function sjf() {
            const queue = [...processes].map(p => ({
                ...p
            }));
            const results = [];
            const gantt = [];
            let time = 0;

            while (queue.length > 0) {
                const available = queue.filter(p => p.arrivalTime <= time);
                if (available.length === 0) {
                    time = Math.min(...queue.map(p => p.arrivalTime));
                    continue;
                }

                available.sort((a, b) => a.burstTime - b.burstTime);
                const p = available[0];
                const idx = queue.indexOf(p);
                queue.splice(idx, 1);

                const ct = time + p.burstTime;
                const tat = ct - p.arrivalTime;
                const wt = tat - p.burstTime;

                results.push({
                    ...p,
                    completionTime: ct,
                    turnaroundTime: tat,
                    waitingTime: wt
                });
                gantt.push({
                    id: p.id,
                    start: time,
                    end: ct,
                    color: p.color
                });
                time = ct;
            }

            return [results, gantt];
        }

        function roundRobin(quantum) {
            const queue = processes.map(p => ({
                ...p,
                remainingTime: p.burstTime
            }));
            const results = [];
            const gantt = [];
            let time = 0;
            const ready = [];
            let i = 0;

            queue.sort((a, b) => a.arrivalTime - b.arrivalTime);

            while (queue.some(p => p.remainingTime > 0) || ready.length > 0) {
                while (i < queue.length && queue[i].arrivalTime <= time) {
                    ready.push(queue[i]);
                    i++;
                }

                if (ready.length === 0) {
                    time = queue[i].arrivalTime;
                    continue;
                }

                const p = ready.shift();
                const exec = Math.min(quantum, p.remainingTime);
                gantt.push({
                    id: p.id,
                    start: time,
                    end: time + exec,
                    color: p.color
                });
                time += exec;
                p.remainingTime -= exec;

                while (i < queue.length && queue[i].arrivalTime <= time) {
                    ready.push(queue[i]);
                    i++;
                }

                if (p.remainingTime > 0) {
                    ready.push(p);
                } else {
                    const ct = time;
                    const tat = ct - p.arrivalTime;
                    const wt = tat - p.burstTime;
                    results.push({
                        ...p,
                        completionTime: ct,
                        turnaroundTime: tat,
                        waitingTime: wt
                    });
                }
            }

            return [results, gantt];
        }

        function displayResults(results, gantt) {
            const avgWT = results.reduce((sum, p) => sum + p.waitingTime, 0) / results.length;
            const avgTAT = results.reduce((sum, p) => sum + p.turnaroundTime, 0) / results.length;

            document.getElementById('avgWT').textContent = avgWT.toFixed(2);
            document.getElementById('avgTAT').textContent = avgTAT.toFixed(2);

            const tbody = document.getElementById('resultsTable');
            tbody.innerHTML = '';
            results.forEach(p => {
                tbody.innerHTML += `
            <tr>
                <td><strong>${p.id}</strong></td>
                <td>${p.arrivalTime}</td>
                <td>${p.burstTime}</td>
                <td>${p.completionTime}</td>
                <td>${p.turnaroundTime}</td>
                <td>${p.waitingTime}</td>
            </tr>
        `;
            });

            // ---- OLD Gantt Chart (boxes) ----
            const ganttChart = document.getElementById('ganttChart');
            const timeLabels = document.getElementById('timeLabels');
            ganttChart.innerHTML = '';
            timeLabels.innerHTML = '';

            let maxTime = Math.max(...gantt.map(g => g.end));
            let scale = Math.max(1, maxTime / 15);

            gantt.forEach(g => {
                const width = Math.max((g.end - g.start) / scale * 60, 60);
                const block = document.createElement('div');
                block.className = 'gantt-block';
                block.style.width = width + 'px';
                block.style.background = g.color;
                block.innerHTML = `<span>${g.id}</span>`;
                ganttChart.appendChild(block);
            });

            let times = [0];
            gantt.forEach(g => times.push(g.end));
            times = [...new Set(times)];

            times.forEach(t => {
                const label = document.createElement('div');
                label.className = 'time-label';
                label.style.minWidth = '60px';
                label.textContent = t;
                timeLabels.appendChild(label);
            });

            // ---- NEW Gantt Chart Graph (line/bar) ----
            const ctx = document.getElementById('ganttGraph').getContext('2d');
            const processLabels = gantt.map(g => g.id);
            const executionTimes = gantt.map(g => g.end - g.start);

            // Destroy previous chart if exists
            if (window.ganttLineChart) window.ganttLineChart.destroy();

            window.ganttLineChart = new Chart(ctx, {
                type: 'bar', // line chart bhi use kar sakte ho 'line'
                data: {
                    labels: processLabels,
                    datasets: [{
                        label: 'Execution Time',
                        data: executionTimes,
                        backgroundColor: gantt.map(g => g.color)
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            document.getElementById('results').classList.add('active');
            document.getElementById('results').scrollIntoView({
                behavior: 'smooth'
            });
        }
    </script>

</body>

</html>