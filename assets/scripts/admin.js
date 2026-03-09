(function() {
    tinymce.create('tinymce.plugins.boton_shortcode', {
        init : function(ed, url) {
            ed.addButton('boton_shortcode', {
                title : 'YouTubeVideo',
                text : 'YouTubeVideo',
                icon: '',
                tooltip: '',
                onclick : function() {
                    ed.insertContent('[youtube id="ID_DEL_VIDEO"]');
                }
            });
        }
    });
    tinymce.PluginManager.add('boton_shortcode', tinymce.plugins.boton_shortcode);
})();