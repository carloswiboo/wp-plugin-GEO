<?php
namespace Geo_Seo\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap geo-seo-guide">
	<h1><?php esc_html_e( 'Guía: ¿para qué sirve cada función?', 'geo-seo-suite' ); ?></h1>
	<p><?php esc_html_e( 'Esta página explica en lenguaje simple qué hace cada parte del plugin, por qué importa y un ejemplo concreto. Sirve como consulta rápida cuando no recuerdes para qué era algo en Ajustes.', 'geo-seo-suite' ); ?></p>

	<div style="max-width:900px;">

		<h2><?php esc_html_e( '1. Meta tags y redes sociales', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Controla cómo se ve tu sitio antes de que alguien entre: el título y la descripción que aparecen en los resultados de Google, y la tarjeta (imagen + título + texto) que se genera automáticamente cuando compartes un link en WhatsApp, Facebook o X.', 'geo-seo-suite' ); ?></p>
		<p><em><?php esc_html_e( 'Ejemplo: cuando alguien comparte la URL de tu sitio en WhatsApp, la vista previa con imagen y texto que aparece la produce este módulo (campos "Imagen social por defecto" y "Meta description por defecto" en Ajustes, o los campos por entrada dentro del editor).', 'geo-seo-suite' ); ?></em></p>

		<h2><?php esc_html_e( '2. Datos estructurados (Schema.org)', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Agrega información oculta en el código de cada página (invisible para quien la visita) que le explica a Google y a las inteligencias artificiales exactamente qué es tu contenido: quién eres, qué tipo de artículo es, qué preguntas responde, cómo se relacionan las páginas entre sí.', 'geo-seo-suite' ); ?></p>
		<p><em><?php esc_html_e( 'Ejemplo: gracias a esto, cuando alguien le pregunta a ChatGPT o Perplexity "¿quién es Gerardo Arroyo?", esas IA tienen más elementos claros y confiables para construir una respuesta citando tu sitio como fuente.', 'geo-seo-suite' ); ?></em></p>

		<h2><?php esc_html_e( '3. Sitemap XML', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Genera automáticamente un mapa con todas las páginas y entradas de tu sitio, en un formato que los buscadores leen directamente, para que sepan qué páginas existen sin tener que descubrirlas navegando enlace por enlace.', 'geo-seo-suite' ); ?></p>
		<p><em><?php esc_html_e( 'Ejemplo: es como entregarle a Google un índice completo del sitio en vez de esperar a que lo encuentre solo. Lo puedes ver en', 'geo-seo-suite' ); ?> <a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( home_url( '/wp-sitemap.xml' ) ); ?></a>.</em></p>

		<h2><?php esc_html_e( '4. robots.txt y bots de IA', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Le indica explícitamente a cada "robot" (programa automático que recorre internet) si puede leer tu sitio o no — incluyendo los bots de las IA modernas: GPTBot (ChatGPT), ClaudeBot (Claude), PerplexityBot (Perplexity), Google-Extended (Gemini), entre otros.', 'geo-seo-suite' ); ?></p>
		<p><em><?php esc_html_e( 'Ejemplo: si los dejas permitidos (lo recomendado si quieres que la gente te encuentre a través de IA), cuando alguien le pregunta a ChatGPT sobre un tema de derecho fiscal en Guanajuato, ese bot puede haber leído tu sitio antes y usarlo como referencia.', 'geo-seo-suite' ); ?></em></p>

		<h2><?php esc_html_e( '5. llms.txt', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Es un archivo especial (parecido al robots.txt, pero pensado específicamente para inteligencia artificial) que resume de un vistazo de qué trata tu sitio y enlaza tus páginas más importantes.', 'geo-seo-suite' ); ?></p>
		<p><em><?php esc_html_e( 'Ejemplo: es como entregarle a la IA un resumen ejecutivo del sitio en vez de que tenga que leer todo el HTML para entender de qué se trata. Se genera solo en', 'geo-seo-suite' ); ?> <a href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( home_url( '/llms.txt' ) ); ?></a>.</em></p>

		<h2><?php esc_html_e( '6. Avisos de legibilidad', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Cada vez que guardas una entrada o página, el plugin la revisa y te avisa si algo puede dificultar que buscadores o IA la entiendan bien: por ejemplo, una imagen sin texto alternativo, contenido muy corto, o falta de subtítulos en un texto largo.', 'geo-seo-suite' ); ?></p>
		<p><em><?php esc_html_e( 'Ejemplo: aparece como una nota amarilla dentro del editor de cada entrada, debajo de los campos de SEO. No corrige nada automáticamente, solo te avisa para que tú decidas si vale la pena ajustarlo.', 'geo-seo-suite' ); ?></em></p>

		<h2><?php esc_html_e( '7. Redirecciones 301', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Sirve para cuando una URL de tu sitio deja de existir o cambia, pero quieres que quien la visite (o un buscador/IA que la tenía guardada) llegue automáticamente a la página correcta en vez de un error 404.', 'geo-seo-suite' ); ?></p>
		<p><em>
			<?php esc_html_e( 'Ejemplo: si la página "/magistrado" cambia de dirección a "/abogado-fiscalista", agregas una redirección de origen "/magistrado" hacia la nueva URL, tipo 301 (permanente). Así nadie ve un error, y Google/las IA transfieren a la nueva URL la relevancia que ya tenía la anterior, en vez de partir de cero.', 'geo-seo-suite' ); ?>
		</em></p>

		<h2><?php esc_html_e( '8. Compatibilidad con otros plugins de SEO', 'geo-seo-suite' ); ?></h2>
		<p><?php esc_html_e( 'Si detecta que también tienes instalado Yoast SEO, Rank Math o All in One SEO, te muestra un aviso para que revises que no estén generando la misma información dos veces (lo cual puede confundir a Google en vez de ayudar).', 'geo-seo-suite' ); ?></p>

	</div>
</div>
