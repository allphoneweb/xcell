jQuery(function($){
    $(document).on("click", ".olp-tab-buttons button", function(){
        var $b = $(this),
            t  = $b.data("target"),
            $w = $b.closest(".olp-tabs");
        $w.find(".olp-tab-buttons button").removeClass("is-active");
        $b.addClass("is-active");
        $w.find(".olp-tab-panel").removeClass("is-active");
        $w.find("#"+t).addClass("is-active");
    });
});