// Module: dashboard chart renderer
(function(){
  document.addEventListener('DOMContentLoaded', function(){
    var chartJson = document.getElementById('chart-surat-data');
    if(!chartJson) return;
    try{
      var cfg = JSON.parse(chartJson.textContent);
      var canvasEl = document.getElementById('chartSurat');
      if(!canvasEl) return;
      var ctx = canvasEl.getContext('2d');

      // Generate smooth pastel gradients per segment using HSL
      function makeSmoothGradients(count, offsetHue){
        offsetHue = offsetHue || 0;
        var grads = [];
        for(var i=0;i<count;i++){
          var hue = Math.round((i * (360 / count) + offsetHue) % 360);
          var start = 'hsl(' + hue + ', 65%, 72%)';
          var end = 'hsl(' + ((hue + 25) % 360) + ', 70%, 58%)';
          var g = ctx.createLinearGradient(0, 0, 0, canvasEl.height || 200);
          g.addColorStop(0, start);
          g.addColorStop(1, end);
          grads.push(g);
        }
        return grads;
      }

      var count = (cfg.data && cfg.data.length) || (cfg.labels && cfg.labels.length) || 3;
      var colors = makeSmoothGradients(count, 12);

      try {
        // If a Chart instance already exists for this canvas, update its dataset colors and options
        if (typeof Chart !== 'undefined' && Chart.getChart) {
          var existing = Chart.getChart(canvasEl);
          if (existing) {
            if (existing.data && existing.data.datasets && existing.data.datasets[0]) {
              existing.data.datasets[0].backgroundColor = colors;
              existing.data.datasets[0].borderColor = 'rgba(255,255,255,0.6)';
              existing.data.datasets[0].borderWidth = 1;
            }
            existing.options = existing.options || {};
            existing.options.maintainAspectRatio = false;
            existing.options.plugins = existing.options.plugins || {};
            existing.options.plugins.legend = existing.options.plugins.legend || { position: 'bottom' };
            existing.update();
            return;
          }
        }
      } catch(e) { /* fall back to creating a new chart */ }

      // Create a fresh chart with smooth gradients
      var chart = new Chart(canvasEl, {
        type: 'doughnut',
        data: {
          labels: cfg.labels,
          datasets: [{
            data: cfg.data,
            backgroundColor: colors,
            borderColor: 'rgba(255,255,255,0.6)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '60%',
          plugins: {
            legend: { position: 'bottom', labels: { color: '#ccc', font: { size: 13 } } },
            tooltip: { backgroundColor: '#222', titleFont: { size: 14, weight: 'bold' }, bodyFont: { size: 13 } }
          }
        }
      });
    }catch(e){ console.warn('dashboard chart init failed', e); }
  });
})();
