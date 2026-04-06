jQuery(function($){

    function updateURLParams(attributes) {
        let url = new URL(window.location)
        
        let orderby = url.searchParams.get('orderby')
        
        $('.smart-filter-input').each(function(){
            let tax = $(this).data('tax')
            url.searchParams.delete(tax)
        })
        
        url.searchParams.delete('min_price')
        url.searchParams.delete('max_price')
        
        $.each(attributes, function(tax, terms){
            $.each(terms, function(i, term){
                if(i === 0) {
                    url.searchParams.set(tax, term)
                } else {
                    url.searchParams.append(tax, term)
                }
            })
        })
        
        let minPrice = $('#min_price').val()
        let maxPrice = $('#max_price').val()
        let minPriceDefault = $('.prw-slider').data('min')
        let maxPriceDefault = $('.prw-slider').data('max')
        
        if(minPrice && minPrice != minPriceDefault) {
            url.searchParams.set('min_price', minPrice)
        }
        
        if(maxPrice && maxPrice != maxPriceDefault) {
            url.searchParams.set('max_price', maxPrice)
        }
        
        if(orderby) {
            url.searchParams.set('orderby', orderby)
        }
        
        window.history.pushState({}, '', url)
    }

    function getURLParams() {
        let url = new URL(window.location)
        let attributes = {}
        
        $('.smart-filter-input').each(function(){
            let tax = $(this).data('tax')
            let values = url.searchParams.getAll(tax)
            
            if(values.length > 0) {
                attributes[tax] = values
            }
        })
        
        return attributes
    }

    function updateClearButton() {
        let hasFilters = $('.smart-filter-input:checked').length > 0
        let minPrice = $('#min_price').val()
        let maxPrice = $('#max_price').val()
        let minPriceDefault = $('.prw-slider').data('min')
        let maxPriceDefault = $('.prw-slider').data('max')
        
        let hasPriceFilter = (minPrice && minPrice != minPriceDefault) || (maxPrice && maxPrice != maxPriceDefault)
        
        if(hasFilters || hasPriceFilter) {
            $('.clear-filters-btn').show()
        } else {
            $('.clear-filters-btn').hide()
        }
    }

    function updateFilterCounts(attributes, minPrice, maxPrice) {
        // אם זה עמוד מבצעים, נוסיף את sale_product_ids
        let queryVars = smartfilter.query_vars;
        if(typeof salesPageData !== 'undefined' && salesPageData.sale_product_ids) {
            queryVars = Object.assign({}, smartfilter.query_vars, {
                sale_product_ids: salesPageData.sale_product_ids
            });
        }
        
        $.ajax({
            url: smartfilter.ajaxurl,
            type: 'POST',
            data: {
                action: 'smart_update_filter',
                attributes: attributes,
                min_price: minPrice,
                max_price: maxPrice,
                query_vars: queryVars
            },
            success: function(counts) {
                // עדכון הספירות בממשק
                $('.smart-filter-input').each(function() {
                    let $input = $(this)
                    let tax = $input.data('tax')
                    let slug = $input.val()
                    let $label = $input.closest('label')
                    let $count = $label.find('.filter-count')
                    
                    if(counts[tax] && counts[tax][slug] !== undefined) {
                        let count = counts[tax][slug]
                        
                        if(count > 0) {
                            $count.text('(' + count + ')')
                            $label.closest('li').show()
                        } else {
                            // הסתרת אפשרויות עם 0 מוצרים
                            $label.closest('li').hide()
                        }
                    }
                })
            }
        })
    }

    function runFilter() {

        let attributes = {}
        let hasFilters = false

        $('.smart-filter-input:checked').each(function() {
            let tax = $(this).data('tax')
            let val = $(this).val()

            if(!attributes[tax]) attributes[tax] = []

            attributes[tax].push(val)
            hasFilters = true
        })

        let minPrice = $('#min_price').val()
        let maxPrice = $('#max_price').val()
        let minPriceDefault = $('.prw-slider').data('min')
        let maxPriceDefault = $('.prw-slider').data('max')
        
        let hasPriceFilter = (minPrice && minPrice != minPriceDefault) || (maxPrice && maxPrice != maxPriceDefault)
        
        let searchTerm = $('#product_search').val().trim()
        let hasSearchFilter = searchTerm.length > 0
        
        if(!hasFilters && !hasPriceFilter && !hasSearchFilter){
            let url = new URL(window.location)
            
            $('.smart-filter-input').each(function(){
                let tax = $(this).data('tax')
                url.searchParams.delete(tax)
            })
            
            url.searchParams.delete('min_price')
            url.searchParams.delete('max_price')
            
            window.location.href = url.toString()
            return
        }

        updateURLParams(attributes)
        updateClearButton()

        disableInfiniteScroll()

        $('html, body').animate({ scrollTop: 0 }, 400)

        $('.products').addClass('loading')

        // אם זה עמוד מבצעים, נוסיף את sale_product_ids
        let queryVars = smartfilter.query_vars;
        if(typeof salesPageData !== 'undefined' && salesPageData.sale_product_ids) {
            queryVars = Object.assign({}, smartfilter.query_vars, {
                sale_product_ids: salesPageData.sale_product_ids
            });
        }

        $.ajax({
            url: smartfilter.ajaxurl,
            type: 'POST',

            data:{
                action:'smart_filter_products',
                attributes:attributes,
                min_price: minPrice,
                max_price: maxPrice,
                search_term: searchTerm,
                query_vars:queryVars
            }, 
            success:function(response) {
                $('.products').html(response)
                setTimeout(function(){
                    $('.products').removeClass('loading')
                },200)
                
                // עדכון ספירות הפילטר
                updateFilterCounts(attributes, minPrice, maxPrice)
            },
            error:function(xhr, status, error){
                $('.products').removeClass('loading')
            }
        })
    }

    function disableInfiniteScroll() {
        $(window).off('scroll.yith_infs')
        $(window).off('touchstart.yith_infs')
        $(window).off('yith_infs_start')
        $(window).off('scroll')
        $(window).off('touchstart')
        $(document).off('yith_infs_added_elem')
        $(document).off('yith_infs_adding_elem')
        
        $('nav.woocommerce-pagination').hide()
        $('.yith-infs-nav').remove()
        $('.yith-infs-loader').remove()
        
        if(typeof yith_infs !== 'undefined' && yith_infs) {
            if(typeof yith_infs.destroy === 'function') {
                try {
                    yith_infs.destroy()
                } catch(e) {}
            }
            yith_infs = null
        }
    }
    
    function initPriceSlider() {
        let slider = document.querySelector('.prw-slider')
        if(!slider || slider._inited || !window.noUiSlider) return

        let inputMin = document.querySelector('#min_price')
        let inputMax = document.querySelector('#max_price')

        let min = parseFloat(slider.dataset.min)
        let max = parseFloat(slider.dataset.max)
        let curMin = parseFloat(slider.dataset.curMin)
        let curMax = parseFloat(slider.dataset.curMax)

        if(!isFinite(min) || !isFinite(max) || min > max) return
        if(!isFinite(curMin)) curMin = min
        if(!isFinite(curMax)) curMax = max

        noUiSlider.create(slider, {
            start: [curMin, curMax],
            connect: true,
            range: { min: min, max: max },
            step: 1,
            behaviour: 'drag',
            direction: 'rtl',
            tooltips: false,
            cssPrefix: 'prw-'
        })

        slider.noUiSlider.on('update', function(values){
            inputMin.value = Math.floor(values[0])
            inputMax.value = Math.ceil(values[1])
        })

        slider.noUiSlider.on('change', function(values){
            runFilter()
        })

        function clampInputs(){
            let vMin = parseInt(inputMin.value || min, 10)
            let vMax = parseInt(inputMax.value || max, 10)
            if(isNaN(vMin)) vMin = min
            if(isNaN(vMax)) vMax = max
            if(vMin < min) vMin = min
            if(vMax > max) vMax = max
            if(vMin > vMax){ let t = vMin; vMin = vMax; vMax = t; }
            slider.noUiSlider.set([vMin, vMax])
        }

        inputMin.addEventListener('change', clampInputs)
        inputMax.addEventListener('change', clampInputs)
        inputMin.addEventListener('keyup', function(e){ 
            if(e.key === 'Enter') runFilter() 
        })
        inputMax.addEventListener('keyup', function(e){ 
            if(e.key === 'Enter') runFilter() 
        })

        slider._inited = true
    }

    $(document).ready(function(){
        let urlFilters = getURLParams()
        
        if(Object.keys(urlFilters).length > 0) {
            $.each(urlFilters, function(tax, terms){
                $.each(terms, function(i, term){
                    $('.smart-filter-input[data-tax="'+tax+'"][value="'+term+'"]').prop('checked', true)
                })
            })
            
            disableInfiniteScroll()
        }

        initPriceSlider()
        updateClearButton()
    })

    $(document).on('click', '.filter-title', function(){
        $(this).toggleClass('active')
        $(this).next('.filter-options').toggleClass('show')
        
        if($(this).next('.price-range-box').length) {
            setTimeout(initPriceSlider, 100)
        }
    })

    $(document).on('change','.smart-filter-input',runFilter)

    // חיפוש עם debounce
    let searchTimeout;
    $(document).on('input', '#product_search', function(){
        clearTimeout(searchTimeout)
        searchTimeout = setTimeout(function(){
            runFilter()
        }, 500) // המתנה של 500ms אחרי שהמשתמש מפסיק להקליד
    })

    $(document).on('click', '.clear-filters-btn', function(){
        $('.smart-filter-input:checked').prop('checked', false)
        
        let minPriceDefault = $('.prw-slider').data('min')
        let maxPriceDefault = $('.prw-slider').data('max')
        
        $('#min_price').val(minPriceDefault)
        $('#max_price').val(maxPriceDefault)
        $('#product_search').val('') // ניקוי שדה החיפוש
        
        if($('.prw-slider')[0] && $('.prw-slider')[0].noUiSlider) {
            $('.prw-slider')[0].noUiSlider.set([minPriceDefault, maxPriceDefault])
        }
        
        runFilter()
    })

})