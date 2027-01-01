/* ==========================================================================
   PIXEL-ART AQUARIUM DASHBOARD - JAVASCRIPT
   ========================================================================== */

let currentMetric = 'pH';
let selectedCurve = 'active';
let selectedIndex = 4;
let alertState = 1;
let todoExpanded = true;
let aquariumIdx = 0;
let viewMode = 'graph';
let currentStudentName = 'Étudiant 1';

const aquariums = ['Aquarium 1', 'Aquarium 2'];

const metricsConfig = {
  pH:  { norm: 7.2, min: 5.5, max: 9.0, unit: '', prev: 7.0, goodMin: 6.5, goodMax: 7.8, warnMin: 6.0, warnMax: 8.5 },
  O2:  { norm: 6.5, min: 2.0, max: 10.0, unit: 'mg/L', prev: 6.0, goodMin: 5.5, goodMax: 8.0, warnMin: 4.0, warnMax: 9.0 },
  '°C':{ norm: 24.5, min: 18.0, max: 30.0, unit: '°C', prev: 24.0, goodMin: 22.0, goodMax: 26.0, warnMin: 20.0, warnMax: 28.0 },
  NO3: { norm: 15.0, min: 0.0, max: 50.0, unit: 'mg/L', prev: 14.0, goodMin: 0.0, goodMax: 25.0, warnMin: 0.0, warnMax: 40.0 },
  NO2: { norm: 0.2, min: 0.0, max: 2.0, unit: 'mg/L', prev: 0.1, goodMin: 0.0, goodMax: 0.3, warnMin: 0.0, warnMax: 0.8 }
};

// Per-aquarium datasets (customize the values for Aquarium 2 as needed)
const aquariumDatasets = {
  1: {
    name: 'Aquarium 1',
    chartData: {
      pH: {
        active:  [6.2, 6.8, 6.5, 7.1, 7.2, 7.5, 7.2],
        average: [6.0, 6.4, 6.2, 6.7, 6.9, 7.1, 7.0]
      },
      O2: {
        active:  [4.0, 5.2, 4.8, 6.1, 6.5, 6.8, 6.4],
        average: [3.8, 4.5, 4.2, 5.5, 6.0, 6.2, 6.1]
      },
      '°C': {
        active:  [22.0, 23.5, 23.0, 24.2, 24.5, 25.0, 24.8],
        average: [21.5, 22.8, 22.5, 23.8, 24.0, 24.4, 24.1]
      },
      NO3: {
        active:  [10.0, 12.0, 11.5, 14.0, 15.0, 16.5, 15.2],
        average: [12.0, 13.5, 12.8, 15.0, 16.0, 17.2, 16.0]
      },
      NO2: {
        active:  [0.2, 0.35, 0.28, 0.45, 0.5, 0.6, 0.42],
        average: [0.25, 0.3, 0.32, 0.4, 0.48, 0.55, 0.45]
      }
    }
  },
  2: {
    name: 'Aquarium 2',
    chartData: {
      pH: {
        active:  [7.0, 7.1, 7.3, 7.2, 7.4, 7.3, 7.2],
        average: [6.8, 7.0, 7.1, 7.1, 7.2, 7.2, 7.1]
      },
      O2: {
        active:  [6.0, 6.2, 6.5, 6.4, 6.7, 6.6, 6.5],
        average: [5.8, 6.0, 6.1, 6.2, 6.3, 6.3, 6.2]
      },
      '°C': {
        active:  [24.0, 24.2, 24.5, 24.3, 24.6, 24.5, 24.4],
        average: [23.8, 24.0, 24.1, 24.1, 24.2, 24.2, 24.1]
      },
      NO3: {
        active:  [14.0, 15.0, 16.0, 15.5, 16.5, 16.0, 15.8],
        average: [13.5, 14.2, 15.0, 15.0, 15.5, 15.5, 15.2]
      },
      NO2: {
        active:  [0.15, 0.18, 0.2, 0.19, 0.21, 0.2, 0.19],
        average: [0.14, 0.16, 0.18, 0.18, 0.19, 0.19, 0.18]
      }
    }
  }
};

// Active dataset loaded from URL
let currentAquariumId = 1;
let chartData = JSON.parse(JSON.stringify(aquariumDatasets[1].chartData));


function loadAquariumFromURL() {
  const params = new URLSearchParams(window.location.search);
  const id = parseInt(params.get('aquarium'), 10);

  if (id === 1 || id === 2) {
    currentAquariumId = id;
  } else {
    currentAquariumId = 1; // default
  }

  const ds = aquariumDatasets[currentAquariumId];
  chartData = JSON.parse(JSON.stringify(ds.chartData));

  // Update UI labels
  const aquaNameEl = document.getElementById('aquariumName');
  if (aquaNameEl) aquaNameEl.textContent = ds.name;

  const panelTitle = document.getElementById('chartPanelTitle');
  if (panelTitle) panelTitle.textContent = `Données de ${ds.name.toLowerCase()}`;

  // Ensure selectedIndex is still valid
  selectedIndex = Math.min(selectedIndex, chartData[currentMetric][selectedCurve].length - 1);
}

const alertStates = [
  { text: 'STATUT : POISSON CONTENT', color: '#2b9348', fishColor: '#2b9348' },
  { text: 'STATUT : POISSON STRESSÉ', color: '#e07a1f', fishColor: '#e07a1f' },
  { text: 'STATUT : POISSON MORT', color: '#d62839', fishColor: '#d62839' }
];

let canvas = null;
let ctx = null;

function toggleViewMode() {
  viewMode = viewMode === 'graph' ? 'numeric' : 'graph';
  const graphView = document.getElementById('graphView');
  const numericView = document.getElementById('numericView');
  const btn = document.getElementById('toggleModeBtn');
  const hint = document.getElementById('modeHint');
  const isNumeric = viewMode === 'numeric';

  graphView.classList.toggle('hidden', isNumeric);
  numericView.classList.toggle('hidden', !isNumeric);
  btn.textContent = isNumeric ? 'Mode graphique' : 'Mode chiffré';
  hint.textContent = isNumeric
    ? 'Utilisez les flèches pour parcourir les valeurs'
    : 'Cliquez sur les points de la courbe';

  if (isNumeric) {
    const val = chartData[currentMetric][selectedCurve][selectedIndex];
    updateDataWindow(val, selectedIndex, selectedCurve);
  } else {
    setTimeout(drawChart, 30);
  }
}

function drawChart() {
  if (!canvas || !ctx) return;
  if (viewMode !== 'graph') return;

  const w = canvas.width;
  const h = canvas.height;
  const padLeft = 52, padRight = 24, padTop = 20, padBottom = 34;

  ctx.clearRect(0, 0, w, h);
  const styles = getComputedStyle(document.body);
  const axisColor = styles.getPropertyValue('--ink').trim() || '#123a52';
  const gridColor = styles.getPropertyValue('--grid').trim() || '#c9ebf8';

  ctx.strokeStyle = axisColor;
  ctx.lineWidth = 3;
  ctx.beginPath();
  ctx.moveTo(padLeft, padTop);
  ctx.lineTo(padLeft, h - padBottom);
  ctx.lineTo(w - padRight, h - padBottom);
  ctx.stroke();

  const cfg = metricsConfig[currentMetric];
  const data = chartData[currentMetric];
  const allVals = [...data.active, ...data.average];
  const dataMin = Math.min(...allVals);
  const dataMax = Math.max(...allVals);
  const span = Math.max(0.1, dataMax - dataMin);
  const yMin = Math.max(cfg.min, dataMin - span * 0.35);
  const yMax = Math.min(cfg.max, dataMax + span * 0.35);

  const steps = 4;
  ctx.font = '11px "Press Start 2P", monospace';
  ctx.fillStyle = axisColor;
  for (let i = 0; i <= steps; i++) {
    const val = yMin + ((yMax - yMin) / steps) * i;
    const y = h - padBottom - ((h - padTop - padBottom) / steps) * i;
    ctx.beginPath();
    ctx.moveTo(padLeft, y);
    ctx.lineTo(w - padRight, y);
    ctx.strokeStyle = gridColor;
    ctx.lineWidth = 1;
    ctx.stroke();
    ctx.fillText(val.toFixed(1), 4, y + 4);
  }

  const totalPoints = data.active.length;
  const getX = (idx) => padLeft + ((w - padLeft - padRight) / (totalPoints - 1)) * idx;
  const getY = (val) => (h - padBottom) - ((val - yMin) / (yMax - yMin)) * (h - padTop - padBottom);

  // Average curve
  ctx.beginPath();
  ctx.strokeStyle = '#f9ad6b';
  ctx.lineWidth = 4;
  data.average.forEach((v, i) => {
    const x = getX(i), y = getY(v);
    if (i === 0) ctx.moveTo(x, y);
    else ctx.lineTo(x, y);
  });
  ctx.stroke();

  // Active curve
  ctx.beginPath();
  ctx.strokeStyle = '#36a9e1';
  ctx.lineWidth = 4;
  data.active.forEach((v, i) => {
    const x = getX(i), y = getY(v);
    if (i === 0) ctx.moveTo(x, y);
    else ctx.lineTo(x, y);
  });
  ctx.stroke();

  // Average points
  data.average.forEach((v, i) => {
    const x = getX(i), y = getY(v);
    ctx.fillStyle = '#f9ad6b';
    ctx.fillRect(x - 5, y - 5, 10, 10);
    ctx.strokeStyle = '#123a52';
    ctx.lineWidth = 2;
    ctx.strokeRect(x - 5, y - 5, 10, 10);
  });

  // Active points
  data.active.forEach((v, i) => {
    const x = getX(i), y = getY(v);
    const isSelected = (selectedCurve === 'active' && selectedIndex === i);
    ctx.fillStyle = isSelected ? '#d2f2ff' : '#36a9e1';
    const size = isSelected ? 14 : 10;
    ctx.fillRect(x - size / 2, y - size / 2, size, size);
    ctx.strokeStyle = '#123a52';
    ctx.lineWidth = 2;
    ctx.strokeRect(x - size / 2, y - size / 2, size, size);
  });
}

function handleCanvasClick(e) {
  if (!canvas) return;
  const rect = canvas.getBoundingClientRect();
  const scaleX = canvas.width / rect.width;
  const scaleY = canvas.height / rect.height;
  const clickX = (e.clientX - rect.left) * scaleX;
  const clickY = (e.clientY - rect.top) * scaleY;

  const w = canvas.width, h = canvas.height;
  const padLeft = 52, padRight = 24, padTop = 20, padBottom = 34;
  const data = chartData[currentMetric];
  const allVals = [...data.active, ...data.average];
  const dataMin = Math.min(...allVals);
  const dataMax = Math.max(...allVals);
  const span = Math.max(0.1, dataMax - dataMin);
  const cfg = metricsConfig[currentMetric];
  const yMin = Math.max(cfg.min, dataMin - span * 0.35);
  const yMax = Math.min(cfg.max, dataMax + span * 0.35);

  const totalPoints = data.active.length;
  let closest = { dist: 999, index: 0, curve: 'active' };
  const getX = (idx) => padLeft + ((w - padLeft - padRight) / (totalPoints - 1)) * idx;
  const getY = (val) => (h - padBottom) - ((val - yMin) / (yMax - yMin)) * (h - padTop - padBottom);

  ['active', 'average'].forEach(curve => {
    data[curve].forEach((v, i) => {
      const px = getX(i), py = getY(v);
      const dist = Math.hypot(clickX - px, clickY - py);
      if (dist < closest.dist) closest = { dist, index: i, curve };
    });
  });

  if (closest.dist < 48) {
    selectedCurve = closest.curve;
    selectedIndex = closest.index;
    const val = data[closest.curve][closest.index];
    updateDataWindow(val, closest.index, closest.curve);
    updateFishAlertFromData();
    drawChart();
    openPointModal(val, closest.index, closest.curve);
  }
}

function updateDataWindow(val, idx, curve) {
  const cfg = metricsConfig[currentMetric];
  document.getElementById('phWindowTitle').textContent = currentMetric;
  document.getElementById('currentPhValue').textContent = val.toFixed(1).replace('.', ',');

  let prevVal = cfg.prev;
  if (idx > 0) prevVal = chartData[currentMetric][curve][idx - 1];
  document.getElementById('prevPhValue').textContent = prevVal.toFixed(1).replace('.', ',');
  document.getElementById('normPhValue').textContent = cfg.norm.toFixed(1).replace('.', ',');

  const pct = Math.max(8, Math.min(92, ((val - cfg.min) / (cfg.max - cfg.min)) * 100));
  document.getElementById('gaugePointer').style.left = pct + '%';
  document.getElementById('gaugeMarker').style.left = pct + '%';

  const input = document.getElementById('newMetricValue');
  if (input) input.value = val.toFixed(1);
}

function switchMetric(metric) {
  currentMetric = metric;
  document.querySelectorAll('.metric-tab').forEach(b => {
    b.classList.toggle('active', b.textContent.trim() === metric);
  });

  const label = document.getElementById('inputMetricLabel');
  if (label) label.textContent = metric;

  selectedIndex = Math.min(selectedIndex, chartData[metric][selectedCurve].length - 1);
  const val = chartData[metric][selectedCurve][selectedIndex];
  updateDataWindow(val, selectedIndex, selectedCurve);
  updateFishAlertFromData();

  if (viewMode === 'graph') drawChart();
}

function addHistoryEntry(text, iconBg = '#d2f2ff', iconLabel = 'DATA') {
  const list = document.getElementById('historyList');
  if (!list) return;
  const item = document.createElement('div');
  item.className = 'history-item';
  item.onclick = () => openHistoryMenu();

  const icon = document.createElement('div');
  icon.className = 'history-icon';
  icon.style.background = iconBg;
  icon.textContent = iconLabel;

  const body = document.createElement('div');
  body.textContent = text;

  item.appendChild(icon);
  item.appendChild(body);
  list.prepend(item);
}

function formatNow() {
  const now = new Date();
  const dd = String(now.getDate()).padStart(2, '0');
  const mm = String(now.getMonth() + 1).padStart(2, '0');
  const hh = String(now.getHours()).padStart(2, '0');
  const min = String(now.getMinutes()).padStart(2, '0');
  return `${dd}/${mm} ${hh}:${min}`;
}

function addTodoItem() {
  const input = document.getElementById('newTodoInput');
  const list = document.getElementById('todoList');
  if (!input || !list) return;

  const text = input.value.trim();
  if (!text) return;

  const item = document.createElement('div');
  item.className = 'todo-item';
  item.onclick = () => toggleTodo(item);

  const checkbox = document.createElement('div');
  checkbox.className = 'todo-checkbox';

  const label = document.createElement('span');
  label.innerHTML = `<strong>Nouvelle tâche :</strong> ${text}`;

  const meta = document.createElement('span');
  meta.className = 'todo-meta';
  meta.textContent = `${currentStudentName} • ${formatNow()}`;

  item.appendChild(checkbox);
  item.appendChild(label);
  item.appendChild(meta);
  list.appendChild(item);
  input.value = '';

  addHistoryEntry(
    `${currentStudentName} : tâche ajoutée "${text}" (${formatNow()})`,
    '#f9ad6b',
    'TODO'
  );
}

function updateFishAlertFromData() {
  const phArr = chartData.pH.active;
  const latestPh = phArr[phArr.length - 1];
  const phCfg = metricsConfig.pH;

  let state = 1;
  let reason = `pH actuel : ${latestPh.toFixed(1)}`;

  if (latestPh >= phCfg.goodMin && latestPh <= phCfg.goodMax) {
    state = 0;
    reason = `pH optimal (${latestPh.toFixed(1)}) : aquarium stable`;
  } else if (latestPh >= phCfg.warnMin && latestPh <= phCfg.warnMax) {
    state = 1;
    reason = `pH hors zone idéale (${latestPh.toFixed(1)}) : poisson stressé`;
  } else {
    state = 2;
    reason = `pH critique (${latestPh.toFixed(1)}) : alerte aquarium`;
  }

  const o2Arr = chartData.O2.active;
  const latestO2 = o2Arr[o2Arr.length - 1];
  if (latestO2 < 4.0) {
    state = Math.max(state, 2);
    reason = `O2 critique (${latestO2.toFixed(1)} mg/L) : poisson en détresse`;
  } else if (latestO2 < 5.5 && state === 0) {
    state = 1;
    reason = `O2 faible (${latestO2.toFixed(1)} mg/L) : poisson stressé`;
  }

  alertState = state;
  const st = alertStates[state];
  const statusEl = document.getElementById('alertStatusText');
  const reasonEl = document.getElementById('alertReasonText');
  const fishSvg = document.getElementById('fishSvg');

  if (statusEl) {
    statusEl.textContent = st.text;
    statusEl.style.color = st.color;
  }
  if (reasonEl) reasonEl.textContent = reason;

  if (fishSvg) {
    const rects = fishSvg.querySelectorAll('rect');
    rects.forEach((r, idx) => {
      if (idx < 5) {
        r.setAttribute('fill', st.fishColor);
        r.removeAttribute('stroke');
      } else {
        r.setAttribute('fill', '#ffffff');
      }
    });
  }
}

function cycleSelectedPoint(dir) {
  const arr = chartData[currentMetric][selectedCurve];
  selectedIndex = (selectedIndex + dir + arr.length) % arr.length;
  const val = arr[selectedIndex];
  updateDataWindow(val, selectedIndex, selectedCurve);
  if (viewMode === 'graph') drawChart();
}

function selectCurve(curve) {
  selectedCurve = curve;
  const val = chartData[currentMetric][curve][selectedIndex];
  updateDataWindow(val, selectedIndex, curve);
  if (viewMode === 'graph') drawChart();
}

function cycleAquarium() {
  aquariumIdx = (aquariumIdx + 1) % aquariums.length;
  const name = aquariums[aquariumIdx];
  document.getElementById('aquariumName').textContent = name;
  const title = document.getElementById('chartPanelTitle');
  if (title) title.textContent = `Données de ${name.toLowerCase()}`;

  addHistoryEntry(
    `${currentStudentName} : changement d'aquarium -> ${name} (${formatNow()})`,
    '#d2f2ff',
    'AQ'
  );
}

function cycleUserProfile() {
  const names = ['Étudiant 1', 'Étudiant 2', 'Binôme Prof'];
  const badge = document.getElementById('activeUserBadge');
  const cur = badge.textContent.replace('Session: ', '');
  const next = names[(names.indexOf(cur) + 1) % names.length];
  badge.textContent = 'Session: ' + next;
  currentStudentName = next;

  const display = document.getElementById('profileDisplayName');
  if (display) display.textContent = next;
}

function toggleTodo(itemEl) {
  itemEl.classList.toggle('done');
  const box = itemEl.querySelector('.todo-checkbox');
  if (box) box.textContent = itemEl.classList.contains('done') ? '✓' : '';
}

function toggleTodoGroup() {
  todoExpanded = !todoExpanded;
  const section = document.getElementById('todoSection');
  if (section) section.style.display = todoExpanded ? 'block' : 'none';
}

function scrollToDataInput() {
  const box = document.getElementById('dataInputBox');
  if (box) box.scrollIntoView({ behavior: 'smooth' });
  const input = document.getElementById('newMetricValue');
  if (input) input.focus();
}

function openSettingsModal() { document.getElementById('settingsModal').classList.add('open'); }
function closeSettingsModal() { document.getElementById('settingsModal').classList.remove('open'); }
function openProfileModal() { document.getElementById('profileModal').classList.add('open'); }
function closeProfileModal() { document.getElementById('profileModal').classList.remove('open'); }

function saveProfile() {
  const student = document.getElementById('studentNameInput').value || 'Étudiant';
  const aqua = document.getElementById('aquariumNameInput').value || 'Aquarium 1';
  const normPh = parseFloat(document.getElementById('normPhInput').value) || 7.2;

  currentStudentName = student;
  document.getElementById('activeUserBadge').textContent = 'Session: ' + student;
  const display = document.getElementById('profileDisplayName');
  if (display) display.textContent = student;

  document.getElementById('aquariumName').textContent = aqua;
  metricsConfig.pH.norm = normPh;
  updateDataWindow(chartData[currentMetric][selectedCurve][selectedIndex], selectedIndex, selectedCurve);

  addHistoryEntry(
    `${student} : profil / norme pH=${normPh} mis à jour (${formatNow()})`,
    '#f9ad6b',
    'PROF'
  );

  closeProfileModal();
}

function toggleDarkMode() {
  document.body.classList.toggle('dark-mode');
  const sw = document.getElementById('darkModeSwitch');
  const isDark = document.body.classList.contains('dark-mode');
  if (sw) sw.classList.toggle('on', isDark);
  localStorage.setItem('aquaDarkMode', isDark ? '1' : '0');
  updateFishAlertFromData();
  if (viewMode === 'graph') drawChart();
}

function openHistoryMenu() {
  selectedIndex = 0;
  updateDataWindow(chartData[currentMetric][selectedCurve][0], 0, selectedCurve);
  if (viewMode === 'graph') drawChart();
}

function openPointModal(val, idx, curve) {
  const label = curve === 'active'
    ? 'Données actives (Courbe bleue)'
    : 'Moyenne générale (Courbe orange)';
  document.getElementById('pointModalInfo').innerHTML = `
    <div><strong>Métrique :</strong> ${currentMetric}</div>
    <div><strong>Point n° :</strong> ${idx + 1}</div>
    <div><strong>Source :</strong> ${label}</div>
    <div><strong>Valeur :</strong> ${val.toFixed(1).replace('.', ',')} ${metricsConfig[currentMetric].unit}</div>
  `;
  document.getElementById('pointModal').classList.add('open');
}
function closePointModal() { document.getElementById('pointModal').classList.remove('open'); }

window.addEventListener('resize', () => { if (viewMode === 'graph') drawChart(); });

window.addEventListener('DOMContentLoaded', () => {
  canvas = document.getElementById('phCanvas');
  ctx = canvas ? canvas.getContext('2d') : null;
  if (canvas) canvas.addEventListener('click', handleCanvasClick);

  const now = new Date();
  const dd = String(now.getDate()).padStart(2, '0');
  const mm = String(now.getMonth() + 1).padStart(2, '0');
  const yy = String(now.getFullYear()).slice(-2);
  document.getElementById('currentDate').textContent = `Date : ${dd}/${mm}/${yy}`;

  const todoInput = document.getElementById('newTodoInput');
  if (todoInput) {
    todoInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') addTodoItem();
    });
  }

  // Restore dark mode from previous page
  if (localStorage.getItem('aquaDarkMode') === '1') {
    document.body.classList.add('dark-mode');
    const sw = document.getElementById('darkModeSwitch');
    if (sw) sw.classList.add('on');
  }

  // Load chosen aquarium from URL (?aquarium=1 or ?aquarium=2)
  loadAquariumFromURL();

  viewMode = 'graph';
  document.getElementById('graphView').classList.remove('hidden');
  document.getElementById('numericView').classList.add('hidden');

  updateDataWindow(chartData[currentMetric][selectedCurve][selectedIndex], selectedIndex, selectedCurve);
  updateFishAlertFromData();
  drawChart();
});