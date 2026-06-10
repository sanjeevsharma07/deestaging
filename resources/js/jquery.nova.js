/* * * * * * * * * * * * * * * * * * * *
<-----<---<--<-< Nova Loader >->-->--->---->
* * * * * * * * * * * * * * * * * * * * */
/*
Brian Bass / 2013
*/

(function($) {
jQuery.fn.novaLoader = function(opts) {
    //OPTIONS
    opts = $.extend({
                'mode':"basic",
                'rowsToShow':10,
                'buffer':200
                },
            opts || {});
    var scrollTargets = null; //FOR SCROLL TARGETS
    var itemTargets = null; //FOR REVEALING ITEMS

    //SCROLL TRIGGER WITH THROTTLE FOR PERFORMANCE
    var didScroll = false;
    function setScrollCheck(scrollHandler){
        //SET SCROLL TRIGGER TO DETECT WHEN USER SCROLLS
        $(window).scroll(function() {
            didScroll = true;
        });
        //CHECK SCROLL UPDATE EVERY 250ms
        setInterval(function() {
            //ONLY DO JS IF USER SCROLLED
            if ( didScroll ) {
                didScroll = false;
                scrollHandler()
            }
        }, 250);
    }

    var holderElement = this;
    if(opts.mode == "basic"){ //BASIC
        scrollTargets = this.find("[data-nova-media], [data-nova-background]"); //SELECT MEDIA ELEMENTS
        setScrollCheck(checkOffset);
        $(window).trigger("scroll");
    }else if (opts.mode == "scroll"){ //SCROLL
        scrollTargets = this.find("[data-nova-scroll]"); //SELECT SCROLL TRIGGER ELEMENT
        setScrollCheck(checkOffset);

        itemGroup = scrollTargets.attr("data-nova-scroll");
        holderElement.find("[data-nova-item]").hide(); // HIDE SET IF NOT DONE IT CSS
        showMore(itemGroup); // LOAD FIRST SET ON LOAD

        $(window).trigger("scroll");
    }else if (opts.mode == "button"){ //BUTTON
        button = this.find("[data-nova-button]"); //SELECT VIEW MORE BUTTON
        button.on("click",function(){
            itemGroup = $(this).attr("data-nova-button");
            showMore(itemGroup, $(this));
            return false;
        });

        itemGroup = button.attr("data-nova-button");
        holderElement.find("[data-nova-item]").hide(); // HIDE SET IF NOT DONE IT CSS
        showMore(itemGroup, button); // LOAD FIRST SET ON LOAD
    }



    //CHECKS OFFSETS TO SEE IF SCROLLED TO ELEMENT
    function checkOffset(){
        scrollTop = $(window).scrollTop() + $(window).height() + opts.buffer;

        scrollTargets.each(function(){
            if($(this).attr("data-nova-media") != "" && $(this).attr("data-nova-background") != ""){
                offset = $(this).offset();
                if(offset.top < scrollTop){
                    if(opts.mode == "basic"){
                        selectMediaLoad($(this));
                    }else if (opts.mode == "scroll"){
                        itemGroup = $(this).attr("data-nova-scroll");
                        showMore(itemGroup);
                    }
                }
            }
        });
    }

    //SHOWS MORE ITEMS
    function showMore(itemGroup, button){

        itemGroupArr = itemGroup.split(",");
        var itemGroupTarget = "";
        $.each(itemGroupArr,function(index, value){
            if(itemGroupTarget){
                itemGroupTarget += ",";
            }
            itemGroupTarget += "[data-nova-item="+value+"]";
        });

        itemTargets = holderElement.find(itemGroupTarget).filter(":lt("+opts.rowsToShow+")"); //SELECT ITEMS TO REVEAL
        var i = 0;
        itemTargets.each(function(){
            //SHOW ELEMENT
            $(this).show();
            $(this).attr("data-nova-item","");

            //LOAD MEDIA
            selectMediaLoad($(this));
            var mediaElements = $(this).find("[data-nova-media]");
            selectMediaLoad(mediaElements);

            //REMOVE BUTTON IF NO MORE ELEMENTS
            if(button){
                itemTargetsCheck = holderElement.find(itemGroupTarget).filter(":lt("+opts.rowsToShow+")"); //SELECT ITEMS TO REVEAL
                if(itemTargetsCheck.length == 0){
                    button.hide();
                }
            }
        });
    }

    //FIGURE OUT TYPE OF MEDIA THEN LOAD IT
    function selectMediaLoad(obj){
        media = obj.attr("data-nova-media");
        background = obj.attr("data-nova-background");
        if(media){
            if (media.match(/youtube\.com\/watch/i)) { //YOUTUBE CONTENT
                loadYoutube(obj);
            }else if(media.match(/http(s?):\/\/(www\.)?vimeo.com\/(\d+)/)){ //VIMEO CONTENT
                loadVimeo(obj);
            }else if(media.match(/http(s?):\/\/(www\.)?viddler.com\/v\/([a-zA-Z0-9]+)/)){ //INLINE CONTENT
                loadViddler(obj);
            } else { //IMAGE
                loadImage(obj);
            }

        }
        if(background){
            loadBackground(obj);
        }
    }

    //IMAGE MEDIA
    function loadImage(obj) {
        var image = obj.attr("data-nova-media");
        obj.attr("src",image);
        obj.attr("data-nova-media","");
    }
    //BG IMAGE MEDIA
    function loadBackground(obj) {
        var image = obj.attr("data-nova-background");
        obj.css("background-image","url("+image+")");
        obj.attr("data-nova-background","");
    }
    //YOUTUBE CONTENT
    function loadYoutube(obj) {

        var videoURL = obj.attr("data-nova-media");
        var videoWidth = obj.width();
        var videoHeight = obj.height();

        var youtubeId = getQueryVar(videoURL,"v");
        content = '<iframe class="novaVideo" src="//www.youtube.com/embed/'+youtubeId+'" width="'+videoWidth+'" height="'+videoHeight+'" frameborder="0" allowfullscreen></iframe>';
        obj.html(content);
        obj.attr("data-nova-media","");

    }
    //VIMEO CONTENT
    function loadVimeo(obj) {

        var videoURL = obj.attr("data-nova-media");
        var videoWidth = obj.width();
        var videoHeight = obj.height();
        var vimeoArr = videoURL.match(/http(s?):\/\/(www\.)?vimeo.com\/(\d+)/);

        content = '<iframe id="novaVideo" src="//player.vimeo.com/video/'+ vimeoArr[3] +'?title=0&amp;byline=0&amp;portrait=0"  width="'+videoWidth+'" height="'+videoHeight+'" frameborder="0" allowfullscreen></iframe>';
        obj.html(content);
        obj.attr("data-nova-media","");

    }

    //VIDDLER CONTENT
    function loadViddler(obj) {

        var videoURL = obj.attr("data-nova-media");
        var videoWidth = obj.width();
        var videoHeight = obj.height();
        var viddlerArr = videoURL.match(/http(s?):\/\/(www\.)?viddler.com\/v\/([a-zA-Z0-9]+)/);

        content = '<iframe src="//www.viddler.com/embed/'+viddlerArr[3]+'/?f=1&offset=0&autoplay=0&disablebranding=0" width="'+videoWidth+'" height="'+videoHeight+'" frameborder="0" mozallowfullscreen="true" webkitallowfullscreen="true"></iframe> ';
        obj.html(content);
        obj.attr("data-nova-media","");

    }

    //GET VARIABLE FROM URL
    function getQueryVar(str,name){
      var regexS = "[\\?&]"+name+"=([^&#]*)";
      var regex = new RegExp( regexS );
      var results = regex.exec( str );
      return ( results == null ) ? "" : results[1];
    }
};
})(jQuery);
