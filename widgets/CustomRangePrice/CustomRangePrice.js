(function(){
  function init(el){
    if(el._inited || !window.noUiSlider) return;

    var slider   = el.querySelector('.prw-slider');
    var inputMin = el.querySelector('input[name=min_price]');
    var inputMax = el.querySelector('input[name=max_price]');
    var btn      = el.querySelector('.prw-btn');

    var min = parseFloat(slider.dataset.min);
    var max = parseFloat(slider.dataset.max);
    var curMin = parseFloat(slider.dataset.curMin);
    var curMax = parseFloat(slider.dataset.curMax);

    if(!isFinite(min) || !isFinite(max) || min > max) return;
    if(!isFinite(curMin)) curMin = min;
    if(!isFinite(curMax)) curMax = max;

    noUiSlider.create(slider, {
      start: [curMin, curMax],
      connect: true,
      range: { min: min, max: max },
      step: 1,
      behaviour: 'drag',
      direction: 'rtl',
      tooltips: false,
      cssPrefix: 'prw-'
    });

    // Slider -> Inputs
    slider.noUiSlider.on('update', function(values){
      inputMin.value = Math.round(values[0]);
      inputMax.value = Math.round(values[1]);
    });

    // Inputs -> Slider (עם ולידציה פשוטה)
    function clampInputs(){
      var vMin = parseInt(inputMin.value || min, 10);
      var vMax = parseInt(inputMax.value || max, 10);
      if(isNaN(vMin)) vMin = min;
      if(isNaN(vMax)) vMax = max;
      if(vMin < min) vMin = min;
      if(vMax > max) vMax = max;
      if(vMin > vMax){ var t = vMin; vMin = vMax; vMax = t; }
      slider.noUiSlider.set([vMin, vMax]);
    }
    inputMin.addEventListener('change', clampInputs);
    inputMax.addEventListener('change', clampInputs);
    inputMin.addEventListener('keyup', function(e){ if(e.key === 'Enter') el.submit(); });
    inputMax.addEventListener('keyup', function(e){ if(e.key === 'Enter') el.submit(); });

    // Submit
    if(btn){ btn.addEventListener('click', function(e){ e.preventDefault(); el.submit(); }); }

    el._inited = true;
  }

  function boot(){
    document.querySelectorAll('form.prw-box').forEach(init);
  }
  if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();