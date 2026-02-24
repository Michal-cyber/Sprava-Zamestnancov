// SEARCH
function Search() {
  let input  = document.getElementById('search'),
      filter = input.value,
      ul     = document.getElementById('list'),
      li     = ul.getElementsByTagName("li");
  for (let i = 0; i < li.length; i++) {
      let nameEl = li[i].getElementsByTagName("strong")[0];
      let val    = nameEl ? nameEl.textContent || nameEl.innerText : '';
      li[i].style.display = val.indexOf(filter) > -1 ? "" : "none";
  }
}

// INLINE EDIT
function enableEdit(id) {
  let li = document.getElementById('emp-' + id)
  if (!li) return;
  li.querySelector('.view-mode').style.display = 'none';
  li.querySelector('.edit-mode').style.display = 'block';
  li.querySelector('.user-flex-container').classList.add('editing');
}

function cancelEdit(id) {
  let li = document.getElementById('emp-' + id)
  li.querySelector('.edit-mode').style.display = 'none';
  li.querySelector('.view-mode').style.display = 'block';
  li.querySelector('.user-flex-container').classList.remove('editing');
}

function deleteEmployee(id, name) { // Zmena argumentov
  if (!confirm(`Naozaj chcete vymazať zamestnanca ${name}?`)) return;
  let li = document.getElementById('emp-' + id);
  let csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
  $.ajax({
      url: '_inc/removeXml.php',
      type: 'POST',
      data: { id: id, csrf: csrf },
      success: function(response) {
          // Response je JSON, skontroluj success
          if (response.success) {
              li.style.transition = 'all 0.4s ease';
              li.style.opacity = '0';
              li.style.transform = 'scale(0.8)';
              setTimeout(() => {
                  li.remove();
                  refreshChart(); // Aktualizuj graf
              }, 400);
          }
      }
  });
}

function saveEdit(id) {
  let li = document.getElementById('emp-' + id);
  let editDiv = li.querySelector('.edit-mode');
  let csrf    = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
  let data = {
      csrf:   csrf,
      id:     id,
      first:  editDiv.querySelector('.emp-first').value.trim(),
      last:   editDiv.querySelector('.emp-last').value.trim(),
      gender: editDiv.querySelector('.emp-gender').value,
      date:   editDiv.querySelector('.e-age').value,
      email:  editDiv.querySelector('.e-email').value.trim()
  };
  if (!data.first || !data.last) { showToast('Meno a priezvisko sú povinné!', 'error'); return; }
  if (!data.email.includes('@'))  { showToast('Neplatný email!', 'error'); return; }
  if (data.date < 18 || data.date > 99) { showToast('Vek musí byť medzi 18 a 99!', 'error'); return; }

  let saveBtn = editDiv.querySelector('.btn-save');
  saveBtn.textContent = '⏳ Ukladám...';
  saveBtn.disabled = true;

  $.ajax({
      url: '_inc/editXml.php',
      type: 'POST',
      data: data,
      success: function() {
          let viewDiv = li.querySelector('.view-mode');
          viewDiv.querySelector('strong').textContent = data.first + ' ' + data.last;

          let ps = viewDiv.querySelectorAll('p');
          ps[1].textContent = 'Gender: ' + data.gender;
          ps[2].textContent = 'Age: '    + data.date;
          ps[3].textContent = 'Email: '  + data.email;

          cancelEdit(id);
          showToast('✅ Uložené!', 'success');
          refreshChart();
      },
      error: function() {
          showToast('❌ Chyba pri ukladaní!', 'error');
          saveBtn.textContent = '💾 Uložiť';
          saveBtn.disabled = false;
      },
    complete: function() {
        saveBtn.textContent = '💾 Uložiť';
        saveBtn.disabled = false;
    }
  });
}

function refreshChart() {
  $.get('_inc/getChartData.php', function(data) {
      if (!window.employeeChart) return;
      window.employeeChart.options.data[0].dataPoints = data.male;
      window.employeeChart.options.data[1].dataPoints = data.female;
      window.employeeChart.render();
  });
}

// TOAST
function showToast(message, type) {
  let existing = document.getElementById('toast');
  if (existing) existing.remove();
  let toast = document.createElement('div');
  toast.id = 'toast';
  toast.textContent = message;
  toast.style.cssText = `
      position:fixed; bottom:30px; right:30px; padding:12px 24px;
      border-radius:10px; font-family:'Inter',sans-serif; font-size:0.9rem;
      font-weight:600; z-index:9999; opacity:1; transition:opacity 0.3s ease;
      background:${type === 'success' ? '#00e664' : '#ff3b3b'};
      color:${type === 'success' ? '#0a0a0a' : '#fff'};
      box-shadow:0 4px 20px ${type === 'success' ? 'rgba(0,230,100,0.3)' : 'rgba(255,59,59,0.3)'};
  `;
  document.body.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 2500);
}

// THEME
(function () {
  if (localStorage.getItem('theme') === 'light') document.body.classList.add('light-mode');
})();

function toggleTheme() {
  const isLight = document.body.classList.toggle('light-mode');
  localStorage.setItem('theme', isLight ? 'light' : 'dark');
  const btn = document.getElementById('theme-toggle');
  if (btn) btn.innerHTML = isLight ? '<span class="icon">🌙</span> Dark mode' : '<span class="icon">☀️</span> Light mode';
  if (window.employeeChart) updateChartTheme(window.employeeChart, isLight);
}

function getChartColors(isLight) {
  return {
      bg:          isLight ? "#ffffff" : "#111111",
      titleColor:  isLight ? "#212529" : "#e2e8e4",
      labelColor:  isLight ? "#6c757d" : "#4a7a5a",
      gridColor:   isLight ? "#e9ecef" : "#1e1e1e",
      maleColor:   isLight ? "#2d6a4f" : "#00e664",
      femaleColor: isLight ? "#f77f00" : "#fcbf49",
  };
}

function updateChartTheme(chart, isLight) {
  const c = getChartColors(isLight);
  chart.options.backgroundColor             = c.bg;
  chart.options.title.fontColor             = c.titleColor;
  chart.options.legend.fontColor            = c.labelColor;
  chart.options.axisX.labelFontColor        = c.labelColor;
  chart.options.axisX.lineColor             = c.gridColor;
  chart.options.axisX.gridColor             = c.gridColor;
  chart.options.axisX.tickColor             = c.gridColor;
  chart.options.axisY.labelFontColor        = c.labelColor;
  chart.options.axisY.lineColor             = c.gridColor;
  chart.options.axisY.gridColor             = c.gridColor;
  chart.options.axisY.tickColor             = c.gridColor;
  chart.options.data[0].color               = c.maleColor;
  chart.options.data[1].color               = c.femaleColor;
  chart.render();
}

// CHART
window.onload = function () {
  const isLight = document.body.classList.contains('light-mode');
  const btn = document.getElementById('theme-toggle');
  if (btn) btn.innerHTML = isLight ? '<span class="icon">🌙</span> Dark mode' : '<span class="icon">☀️</span> Light mode';

  // Dáta sú pripravené z PHP (chart.php)
  const chartData = window._chartData;
  if (!chartData || !document.getElementById('chartContainer')) return;

  const c = getChartColors(isLight);

  const chart = new CanvasJS.Chart("chartContainer", {
      backgroundColor: c.bg,
      animationEnabled: true,
      title: {
          text: "Zamestnanci podľa vekových skupín a pohlavia",
          fontColor: c.titleColor,
          fontFamily: "Sora, Segoe UI, sans-serif",
          fontWeight: "bold",
          fontSize: 18,
          padding: 16
      },
      legend: {
          cursor: "pointer",
          fontFamily: "Inter, Segoe UI, sans-serif",
          fontColor: c.labelColor,
          fontSize: 13,
          itemclick: function(e) {
              e.dataSeries.visible = !(e.dataSeries.visible === false ? false : true);
              chart.render();
          }
      },
      axisX: {
          title: "Veková skupina",
          titleFontColor: c.labelColor,
          titleFontFamily: "Inter, Segoe UI, sans-serif",
          titleFontSize: 12,
          labelFontColor: c.labelColor,
          labelFontFamily: "Inter, Segoe UI, sans-serif",
          labelFontSize: 13,
          tickColor: c.gridColor,
          lineColor: c.gridColor,
          gridColor: c.gridColor
      },
      axisY: {
          title: "Počet zamestnancov",
          titleFontColor: c.labelColor,
          titleFontFamily: "Inter, Segoe UI, sans-serif",
          titleFontSize: 12,
          labelFontColor: c.labelColor,
          labelFontFamily: "Inter, Segoe UI, sans-serif",
          labelFontSize: 12,
          tickColor: c.gridColor,
          lineColor: c.gridColor,
          gridColor: c.gridColor,
          gridDashType: "dash",
          interval: 1,
          minimum: 0
      },
      toolTip: {
          shared: true,
          borderColor: c.gridColor,
          backgroundColor: isLight ? "#fff" : "#1a1a1a",
          fontColor: c.titleColor,
          fontFamily: "Inter, Segoe UI, sans-serif"
      },
      data: [
          {
              type: "column",
              name: "Muži",
              showInLegend: true,
              color: c.maleColor,
              cornerRadiusTopLeft: 4,
              cornerRadiusTopRight: 4,
              indexLabel: "{y}",
              indexLabelFontColor: c.maleColor,
              indexLabelFontFamily: "Inter, Segoe UI, sans-serif",
              indexLabelFontSize: 11,
              indexLabelPlacement: "outside",
              dataPoints: chartData.male
          },
          {
              type: "column",
              name: "Ženy",
              showInLegend: true,
              color: c.femaleColor,
              cornerRadiusTopLeft: 4,
              cornerRadiusTopRight: 4,
              indexLabel: "{y}",
              indexLabelFontColor: c.femaleColor,
              indexLabelFontFamily: "Inter, Segoe UI, sans-serif",
              indexLabelFontSize: 11,
              indexLabelPlacement: "outside",
              dataPoints: chartData.female
          }
      ]
  });

  window.employeeChart = chart;
  chart.render();
};