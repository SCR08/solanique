<?php
/**
 * Terms & Conditions page template.
 *
 * Template Name: Terms & Conditions
 *
 * @package Solanique
 */

defined( 'ABSPATH' ) || exit;

get_header();

$is_spanish = function_exists( 'sg_is_spanish' ) && sg_is_spanish();
$editor_content = function_exists( 'solanique_get_current_page_editor_content' ) ? solanique_get_current_page_editor_content() : '';
$has_editor_content = '' !== $editor_content;
$copy       = $is_spanish ? array(
	'eyebrow'      => 'Políticas legales',
	'title'        => 'Términos y Condiciones',
	'updated'      => sprintf( 'Última actualización: %s', get_the_modified_date( 'j F Y' ) ),
	'intro'        => 'Estos Términos y Condiciones describen el uso del sitio web de Solanique Group y sus canales de consulta. Los servicios y las operaciones concretas se rigen por los acuerdos y las divulgaciones que correspondan a cada caso.',
	'nav_label'    => 'Secciones de Términos y Condiciones',
	'sections'     => array(
		array(
			'title' => 'Alcance del sitio web',
			'body'  => 'El sitio presenta información general sobre Solanique Group, Capital, Estate, Concierge, Solanique Club y el Programa de Estudiantes Internacionales. Consulte con el equipo los detalles, el alcance y la disponibilidad de cualquier servicio antes de tomar una decisión.',
		),
		array(
			'title' => 'Consultas y acuerdos de servicio',
			'body'  => 'Enviar una consulta solicita información o seguimiento; no constituye una compra de propiedad, aprobación hipotecaria, compromiso de inversión, admisión escolar ni reserva de alojamiento. Los honorarios, las responsabilidades, los plazos y cualquier servicio contratado deben establecerse en los acuerdos correspondientes.',
		),
		array(
			'title' => 'Servicios inmobiliarios e hipotecarios',
			'body'  => 'Los servicios sujetos a regulación deben tratarse con el profesional autorizado y la correduría que correspondan a la operación. La información del sitio no sustituye los acuerdos de representación, las divulgaciones hipotecarias ni otros documentos exigibles. Revise estos documentos y plantee sus preguntas antes de firmar o comprometer fondos.',
		),
		array(
			'title' => 'Información y decisiones individuales',
			'body'  => 'El contenido general del sitio no es asesoría legal, fiscal, de inversión o migratoria personalizada. Las decisiones dependen de sus circunstancias y de la evaluación del profesional o proveedor competente. No interprete el contenido como una garantía de financiación, rentabilidad, admisión, visado o disponibilidad de alojamiento.',
		),
		array(
			'title' => 'Uso responsable y contenido',
			'body'  => 'Utilice el sitio de forma lícita y proporcione información de contacto precisa. No intente acceder a áreas restringidas, introducir código malicioso, interferir con el servicio ni presentar consultas fraudulentas. Respete los derechos sobre textos, marcas, fotografías y otros materiales; cualquier reproducción debe contar con autorización o estar permitida por la ley.',
		),
		array(
			'title' => 'Privacidad y comunicaciones',
			'body'  => 'La Política de Privacidad explica el tratamiento de la información relacionada con el sitio y sus canales de consulta. No envíe documentos de identidad, datos financieros confidenciales ni información sensible de menores mediante formularios generales o correo electrónico. El consentimiento para responder una consulta no debe interpretarse como autorización general para mensajes promocionales.',
		),
		array(
			'title' => 'Enlaces y proveedores externos',
			'body'  => 'El sitio puede enlazar a plataformas o proveedores externos. Sus servicios y prácticas de privacidad se rigen por sus propios términos. Un enlace no sustituye la evaluación del proveedor ni confirma una afiliación, aprobación o disponibilidad que no se haya indicado expresamente.',
		),
		array(
			'title' => 'Actualizaciones y derechos del consumidor',
			'body'  => 'El contenido y la disponibilidad del sitio pueden cambiar. Confirme la información relevante antes de basar una decisión en ella. Ninguna disposición de estos términos pretende excluir derechos del consumidor, deberes profesionales u obligaciones que no puedan excluirse conforme a la legislación aplicable.',
		),
		array(
			'title' => 'Acuerdos específicos y legislación aplicable',
			'body'  => 'Estos términos se refieren al sitio web y no reemplazan los acuerdos de una operación concreta. La legislación y los derechos aplicables dependen del servicio, la ubicación y las circunstancias de la operación. Estos términos no establecen arbitraje obligatorio ni un tribunal exclusivo para sus reclamaciones.',
		),
		array(
			'title' => 'Contacto',
			'body'  => 'Para preguntas sobre este sitio o estos términos, contacte a Solanique Group en inquiry@solaniquegroup.com o al +1 647 466 6314. Para una operación inmobiliaria o hipotecaria en curso, utilice también el canal de la correduría identificado en sus documentos de servicio.',
		),
	),
) : array(
	'eyebrow'      => 'Legal policies',
	'title'        => 'Terms & Conditions',
	'updated'      => sprintf( 'Last Updated: %s', get_the_modified_date( 'F j, Y' ) ),
	'intro'        => 'These Terms & Conditions describe use of the Solanique Group website and its inquiry channels. Specific services and transactions are governed by the agreements and disclosures applicable to each situation.',
	'nav_label'    => 'Terms & Conditions sections',
	'sections'     => array(
		array(
			'title' => 'Website scope',
			'body'  => 'This website provides general information about Solanique Group, Capital, Estate, Concierge, Solanique Club, and the International Student Program. Confirm the details, scope, and availability of any service with the team before making a decision.',
		),
		array(
			'title' => 'Inquiries and service agreements',
			'body'  => 'Submitting an inquiry requests information or follow-up; it is not a property purchase, mortgage approval, investment commitment, school admission, or accommodation reservation. Fees, responsibilities, timelines, and any contracted services must be set out in the relevant agreements.',
		),
		array(
			'title' => 'Real estate and mortgage services',
			'body'  => 'Regulated services must be addressed with the authorized professional and brokerage responsible for the transaction. Website information does not replace representation agreements, mortgage disclosures, or other applicable documents. Review those documents and ask questions before signing or committing funds.',
		),
		array(
			'title' => 'Information and individual decisions',
			'body'  => 'General website content is not personalized legal, tax, investment, or immigration advice. Decisions depend on your circumstances and assessment by the appropriate professional or provider. Do not interpret the content as a guarantee of financing, returns, admission, a visa, or accommodation availability.',
		),
		array(
			'title' => 'Responsible use and content',
			'body'  => 'Use the website lawfully and provide accurate contact information. Do not attempt to access restricted areas, introduce malicious code, disrupt the service, or submit fraudulent inquiries. Respect rights in text, brands, photographs, and other materials; reproduction must be authorized or permitted by law.',
		),
		array(
			'title' => 'Privacy and communications',
			'body'  => 'The Privacy Policy explains the handling of information connected to the website and its inquiry channels. Do not send identity documents, confidential financial information, or sensitive information about minors through general forms or email. Consent to follow up on an inquiry must not be treated as blanket permission for promotional messages.',
		),
		array(
			'title' => 'External links and providers',
			'body'  => 'The website may link to external platforms or providers. Their services and privacy practices are subject to their own terms. A link does not replace your assessment of a provider or confirm any affiliation, approval, or availability not expressly stated.',
		),
		array(
			'title' => 'Updates and consumer rights',
			'body'  => 'Website content and availability may change. Confirm relevant information before relying on it for a decision. Nothing in these terms is intended to exclude consumer rights, professional duties, or obligations that cannot be excluded under applicable law.',
		),
		array(
			'title' => 'Specific agreements and applicable law',
			'body'  => 'These terms concern the website and do not replace agreements for a specific transaction. Applicable laws and rights depend on the service, location, and circumstances of the transaction. These terms do not establish compulsory arbitration or an exclusive court for your claims.',
		),
		array(
			'title' => 'Contact',
			'body'  => 'For questions about this website or these terms, contact Solanique Group at inquiry@solaniquegroup.com or +1 647 466 6314. For an ongoing real estate or mortgage transaction, also use the brokerage channel identified in your service documents.',
		),
	),
);

if ( $has_editor_content ) {
	$page_title = get_the_title();

	if ( '' !== $page_title ) {
		$copy['title'] = $page_title;
	}

	$copy['updated'] = $is_spanish
		? sprintf( 'Última actualización: %s', get_the_modified_date( 'j F Y' ) )
		: sprintf( 'Last Updated: %s', get_the_modified_date( 'F j, Y' ) );
	$copy['intro']   = $is_spanish
		? 'Revise los Términos y Condiciones publicados para el sitio web de Solanique Group.'
		: 'Review the published Terms & Conditions for the Solanique Group website.';
}
?>

<main class="sg-legal-page">
	<section class="sg-legal-hero" aria-labelledby="sg-terms-conditions-title">
		<div class="sg-container sg-container--lg">
			<div class="sg-legal-hero__content sg-flow" data-sg-stagger>
				<p class="sg-legal-page__eyebrow" data-sg-reveal="fade-up"><?php echo esc_html( $copy['eyebrow'] ); ?></p>
				<h1 id="sg-terms-conditions-title" class="sg-legal-page__title" data-sg-reveal="fade-up"><?php echo esc_html( $copy['title'] ); ?></h1>
				<p class="sg-legal-page__updated" data-sg-reveal="fade-up"><?php echo esc_html( $copy['updated'] ); ?></p>
				<p class="sg-legal-page__intro" data-sg-reveal="fade-up"><?php echo esc_html( $copy['intro'] ); ?></p>
			</div>
		</div>
	</section>

	<section class="sg-section sg-legal-page__body" aria-label="<?php echo esc_attr( $copy['nav_label'] ); ?>">
		<div class="sg-container sg-container--lg">
			<?php if ( $has_editor_content ) : ?>
				<div class="sg-legal-page__editor-shell">
					<article class="sg-legal-section sg-legal-page__editor-content">
						<?php echo wp_kses_post( $editor_content ); ?>
					</article>
				</div>
			<?php else : ?>
				<div class="sg-legal-page__layout">
					<nav class="sg-legal-page__nav" aria-label="<?php echo esc_attr( $copy['nav_label'] ); ?>">
						<ol class="sg-legal-page__nav-list">
							<?php foreach ( $copy['sections'] as $index => $section ) : ?>
								<li>
									<a href="#sg-terms-section-<?php echo esc_attr( (string) ( $index + 1 ) ); ?>">
										<?php echo esc_html( $section['title'] ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ol>
					</nav>

					<div class="sg-legal-page__sections">
						<?php foreach ( $copy['sections'] as $index => $section ) : ?>
							<section id="sg-terms-section-<?php echo esc_attr( (string) ( $index + 1 ) ); ?>" class="sg-legal-section" aria-labelledby="sg-terms-section-<?php echo esc_attr( (string) ( $index + 1 ) ); ?>-title">
								<p class="sg-legal-section__number"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
								<h2 id="sg-terms-section-<?php echo esc_attr( (string) ( $index + 1 ) ); ?>-title" class="sg-legal-section__title"><?php echo esc_html( $section['title'] ); ?></h2>
								<div class="sg-legal-section__content"><p><?php echo esc_html( $section['body'] ); ?></p></div>
							</section>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
