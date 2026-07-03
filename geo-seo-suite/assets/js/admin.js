(function ( $ ) {
	'use strict';

	/**
	 * Botón "Seleccionar imagen" reutilizable para cualquier campo de texto
	 * que guarde una URL de imagen. Requiere wp_enqueue_media().
	 *
	 * Estructura esperada en el HTML:
	 * <input id="mi_campo" ... />
	 * <button class="geo-seo-media-button" data-target="mi_campo">Seleccionar imagen</button>
	 * <button class="geo-seo-media-remove" data-target="mi_campo">Quitar</button>
	 * <img id="mi_campo_preview" />
	 */
	$( document ).on( 'click', '.geo-seo-media-button', function ( e ) {
		e.preventDefault();

		var button      = $( this );
		var targetInput = $( '#' + button.data( 'target' ) );
		var preview     = $( '#' + button.data( 'target' ) + '_preview' );
		var removeBtn   = $( '.geo-seo-media-remove[data-target="' + button.data( 'target' ) + '"]' );

		var frame = wp.media( {
			title: button.data( 'title' ) || 'Seleccionar imagen',
			button: { text: 'Usar esta imagen' },
			multiple: false
		} );

		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();
			targetInput.val( attachment.url ).trigger( 'change' );
			if ( preview.length ) {
				preview.attr( 'src', attachment.url ).show();
			}
			removeBtn.show();
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.geo-seo-media-remove', function ( e ) {
		e.preventDefault();

		var button      = $( this );
		var targetInput = $( '#' + button.data( 'target' ) );
		var preview     = $( '#' + button.data( 'target' ) + '_preview' );

		targetInput.val( '' ).trigger( 'change' );
		preview.hide().attr( 'src', '' );
		button.hide();
	} );
} )( jQuery );
