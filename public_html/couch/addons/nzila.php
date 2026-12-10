<?php
if ( !defined('K_COUCH_DIR') ) die(); // cannot be loaded directly

// Tags próprios do site Salud (Agência Nzila)
// <cms:destaque campo /> : escapa o texto, transforma *palavra* em <em>palavra</em> e quebras de linha em <br>
// <cms:attr campo />     : escapa o texto para uso dentro de atributos HTML
class NzilaTags{
    static function destaque( $params, $node ){
        $v = isset($params[0]) ? $params[0]['rhs'] : '';
        $v = htmlspecialchars( trim($v), ENT_QUOTES, 'UTF-8' );
        $v = preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', $v );
        return nl2br( $v, false );
    }
    static function attr( $params, $node ){
        $v = isset($params[0]) ? $params[0]['rhs'] : '';
        return htmlspecialchars( trim($v), ENT_QUOTES, 'UTF-8' );
    }
    static function digitos( $params, $node ){
        $v = isset($params[0]) ? $params[0]['rhs'] : '';
        return preg_replace( '/\D/', '', $v );
    }
}
$FUNCS->register_tag( 'destaque', array('NzilaTags', 'destaque') );
$FUNCS->register_tag( 'attr', array('NzilaTags', 'attr') );
$FUNCS->register_tag( 'digitos', array('NzilaTags', 'digitos') );
