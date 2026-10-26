<?php
/**
 * Private KI: the main offer. One content source in three languages (de, en, zh),
 * rendered on the home page (de), /leistungen/private-ki/ (de), /en/ and /zh/.
 *
 * @package Albato
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Languages with their landing page, html lang and Open Graph locale.
 */
function albato_languages() {
	return array(
		'de' => array( 'label' => 'DE', 'name' => 'Deutsch', 'url' => '/', 'pk' => '/leistungen/private-ki/', 'html' => 'de-DE', 'og' => 'de_DE' ),
		'en' => array( 'label' => 'EN', 'name' => 'English', 'url' => '/en/', 'pk' => '/en/', 'html' => 'en', 'og' => 'en_GB' ),
		'zh' => array( 'label' => '中文', 'name' => '中文', 'url' => '/zh/', 'pk' => '/zh/', 'html' => 'zh-Hans', 'og' => 'zh_CN' ),
	);
}

/**
 * Language of the current request (only the /en/ and /zh/ pages are not German).
 */
function albato_lang() {
	if ( is_page( 'en' ) ) {
		return 'en';
	}
	if ( is_page( 'zh' ) ) {
		return 'zh';
	}
	return 'de';
}

/**
 * All texts for Private KI.
 *
 * @param string $lang de|en|zh.
 * @return array
 */
function albato_pk_text( $lang = 'de' ) {
	$t = array(
		'de' => array(
			'eyebrow'   => 'Private KI · für kleine Unternehmen, Mittelstand und Einrichtungen',
			'h1'        => 'Ihre eigene KI.',
			'h1_accent' => 'Auf Ihrem Server in Deutschland.',
			'lead'      => 'Geben Sie lästige Routinearbeit jetzt an eine KI ab, die nur Ihnen gehört. Wir richten sie auf Ihre Abläufe ein und betreiben sie auf einem eigenen Server in Deutschland, in der Cloud oder bei Ihnen vor Ort.',
			'btn_main'  => 'Kostenloses Erstgespräch',
			'btn_more'  => 'So funktioniert Private KI',
			'trust'     => array( 'Daten bleiben in Deutschland', 'Kein Training mit Ihren Daten', 'Betrieb und Wartung inklusive' ),
			'visual'    => array(
				'label'  => 'private-ki://ihr-betrieb',
				'status' => 'online',
				'inputs' => array( 'E-Mails', 'Angebote', 'Belege' ),
				'server' => 'KI-Server',
				'where'  => 'Rechenzentrum in Deutschland',
				'checks' => array(
					array( 'Modell läuft auf Ihrem Server', 'Keine Daten an US-Dienste' ),
					array( 'Ihr Wissen ist angebunden', 'Handbücher, Vorlagen, Verträge' ),
					array( 'Überwachung und Backup aktiv', 'Jede Nacht gesichert' ),
				),
			),
			'why_eye'   => 'Warum eine eigene KI',
			'why_h2'    => 'Sicher, maßgeschneidert und immer erreichbar',
			'why'       => array(
				array( 'shield', 'Ihre Daten bleiben bei Ihnen', 'Die KI läuft auf einem eigenen Server in einem deutschen Rechenzentrum oder in Ihrem Büro. Kundendaten gehen nicht an US-Anbieter und trainieren keine fremden Modelle.' ),
				array( 'sliders', 'Maßgeschneidert für Ihren Betrieb', 'Wir binden Ihre Dokumente, Vorlagen und Fachbegriffe an. So antwortet die KI wie ein eingearbeiteter Kollege.' ),
				array( 'pulse', 'Kein Ausfall durch fremde Dienste', 'Ihre KI hängt nicht an ChatGPT und Co. Wir überwachen den Server rund um die Uhr, spielen Updates ein und sichern Ihre Daten.' ),
				array( 'bolt', 'Arbeit in einem Bruchteil der Zeit', 'E-Mails beantworten, Angebote schreiben, Belege erfassen, Wissen finden. Was heute Stunden dauert, erledigt die KI in Minuten.' ),
			),
			'who_eye'   => 'Für wen',
			'who_h2'    => 'Für Betriebe, die Zeit sparen und Daten schützen wollen',
			'who'       => array(
				array( 'wrench', 'Handwerk und Dienstleister', 'Angebote aus Notizen erstellen, Anfragen beantworten, Termine vorbereiten.' ),
				array( 'scale', 'Praxen und Kanzleien', 'Schriftverkehr vorsortieren, Unterlagen zusammenfassen, sensible Daten im Haus behalten.' ),
				array( 'building', 'Mittelstand', 'Wissen aus Handbüchern und Verträgen finden, Berichte erstellen, Belege erfassen.' ),
				array( 'people', 'Vereine, Verbände und Verwaltungen', 'Anfragen von Mitgliedern und Bürgern beantworten, Protokolle erstellen, Formulare prüfen.' ),
			),
			'opt_eye'   => 'Cloud oder lokal',
			'opt_h2'    => 'Sie entscheiden, wo Ihre KI läuft',
			'opt'       => array(
				array( 'server', 'Eigener Cloud-Server in Deutschland', 'Ein dedizierter Server in einem deutschen Rechenzentrum, nur für Sie. Schnell startklar, ohne eigene Hardware.' ),
				array( 'office', 'Lokal in Ihrem Büro', 'Ein KI-Server in Ihren Räumen. Ihre Daten verlassen Ihr Netzwerk nicht.' ),
			),
			'how_eye'   => 'Ablauf',
			'how_h2'    => 'In drei Schritten zur eigenen KI',
			'how'       => array(
				array( 'Kostenloses Erstgespräch', 'Wir hören zu und finden die Aufgaben, bei denen KI Ihnen am meisten Zeit spart.' ),
				array( 'Einrichtung in Deutschland', 'Wir wählen Modell und Server, binden Ihre Daten an und testen mit Ihrem Team. Ein erster Prototyp steht meist nach wenigen Wochen.' ),
				array( 'Betrieb und Weiterentwicklung', 'Updates, Überwachung, Datensicherung und Support aus einer Hand. Sie kümmern sich um Ihre Kunden.' ),
			),
			'tech_eye'  => 'Technik',
			'tech_text' => 'Wir setzen auf leistungsfähige offene Modelle, die ohne Verbindung zu fremden Diensten laufen.',
			'faq_h2'    => 'Häufige Fragen zu Private KI',
			'faq'       => array(
				array( 'Was kostet eine eigene KI?', 'Das hängt von Umfang und Server ab. Nach dem Erstgespräch erhalten Sie ein unverbindliches Angebot. Wir arbeiten selbst mit KI und sind schlank aufgestellt, das hält die Kosten niedrig.' ),
				array( 'Ist eine eigene KI so gut wie ChatGPT?', 'Für Ihre konkreten Aufgaben oft ja. Offene Modelle wie Llama, Mistral oder Qwen sind sehr leistungsfähig, und mit Ihren eigenen Daten liefern sie passende Antworten.' ),
				array( 'Brauchen wir eigene Hardware?', 'Nein. Für den Start reicht ein Cloud-Server in Deutschland. Auf Wunsch richten wir die KI später auch lokal bei Ihnen ein.' ),
				array( 'Ist das DSGVO-konform möglich?', 'Die Verarbeitung bleibt in Deutschland, und Sie behalten die Kontrolle. Wir planen den Datenschutz von Anfang an mit, inklusive Auftragsverarbeitungsvertrag. Eine rechtliche Prüfung im Einzelfall ersetzt das nicht.' ),
				array( 'Wie lange dauert die Einführung?', 'Ein erster Prototyp steht meist nach wenigen Wochen. Danach erweitern wir die KI Schritt für Schritt.' ),
			),
			'cta_h2'    => 'Worauf warten Sie noch?',
			'cta_text'  => 'Das Erstgespräch ist kostenlos und unverbindlich. Wir zeigen Ihnen, welche Aufgaben eine eigene KI in Ihrem Betrieb übernehmen kann.',
			'cta_main'  => 'Erstgespräch vereinbaren',
			'cta_mail'  => 'E-Mail schreiben',
			'home_more' => 'Alles zu Private KI',
			'about_h2'  => '',
			'about'     => '',
			'contact_h2' => '',
		),
		'en' => array(
			'eyebrow'   => 'Private AI · for small businesses, SMEs and organisations',
			'h1'        => 'Your own AI.',
			'h1_accent' => 'On your own server in Germany.',
			'lead'      => 'Hand repetitive work to an AI that belongs to you alone. We tailor it to your processes and run it on a dedicated server in Germany, in the cloud or on your premises.',
			'btn_main'  => 'Free consultation',
			'btn_more'  => 'How it works',
			'trust'     => array( 'Data stays in Germany', 'No training on your data', 'Operation and maintenance included' ),
			'visual'    => array(
				'label'  => 'private-ai://your-business',
				'status' => 'online',
				'inputs' => array( 'Emails', 'Quotes', 'Receipts' ),
				'server' => 'AI server',
				'where'  => 'Data centre in Germany',
				'checks' => array(
					array( 'Model runs on your server', 'No data sent to US services' ),
					array( 'Your knowledge is connected', 'Manuals, templates, contracts' ),
					array( 'Monitoring and backup active', 'Backed up every night' ),
				),
			),
			'why_eye'   => 'Why your own AI',
			'why_h2'    => 'Secure, tailored and always available',
			'why'       => array(
				array( 'shield', 'Your data stays with you', 'The AI runs on a dedicated server in a German data centre or in your office. Customer data is not passed to US providers and does not train third-party models.' ),
				array( 'sliders', 'Tailored to your business', 'We connect your documents, templates and terminology, so the AI answers like an experienced colleague.' ),
				array( 'pulse', 'No outages from third-party services', 'Your AI does not depend on ChatGPT and similar services. We monitor the server around the clock, install updates and back up your data.' ),
				array( 'bolt', 'Work done in a fraction of the time', 'Answering emails, writing quotes, capturing receipts, finding knowledge. Tasks that take hours today take minutes.' ),
			),
			'who_eye'   => 'Who it is for',
			'who_h2'    => 'For businesses that want to save time and protect data',
			'who'       => array(
				array( 'wrench', 'Trades and service providers', 'Turn notes into quotes, answer enquiries, prepare appointments.' ),
				array( 'scale', 'Medical practices and law firms', 'Pre-sort correspondence, summarise documents, keep sensitive data in-house.' ),
				array( 'building', 'Small and mid-sized companies', 'Find knowledge in manuals and contracts, create reports, capture receipts.' ),
				array( 'people', 'Associations and public bodies', 'Answer enquiries from members and citizens, draft minutes, check forms.' ),
			),
			'opt_eye'   => 'Cloud or on-premises',
			'opt_h2'    => 'You decide where your AI runs',
			'opt'       => array(
				array( 'server', 'Dedicated cloud server in Germany', 'A server in a German data centre, reserved for you. Quick to start, no hardware of your own needed.' ),
				array( 'office', 'On-premises in your office', 'An AI server on your premises. Your data never leaves your network.' ),
			),
			'how_eye'   => 'Process',
			'how_h2'    => 'Your own AI in three steps',
			'how'       => array(
				array( 'Free initial consultation', 'We listen and identify the tasks where AI saves you the most time.' ),
				array( 'Set-up in Germany', 'We choose the model and server, connect your data and test with your team. A first prototype is usually ready within a few weeks.' ),
				array( 'Operation and improvement', 'Updates, monitoring, backups and support from one source. You focus on your customers.' ),
			),
			'tech_eye'  => 'Technology',
			'tech_text' => 'We use capable open models that run without any connection to third-party services.',
			'faq_h2'    => 'Frequently asked questions',
			'faq'       => array(
				array( 'What does a private AI cost?', 'That depends on scope and server. After the initial consultation you receive a non-binding quote. We use AI ourselves and keep overheads lean, which keeps costs low.' ),
				array( 'Is a private AI as good as ChatGPT?', 'For your specific tasks, often yes. Open models such as Llama, Mistral and Qwen are very capable, and with your own data they give relevant answers.' ),
				array( 'Do we need our own hardware?', 'No. A cloud server in Germany is enough to start. If you wish, we can later run the AI on your premises.' ),
				array( 'Can this be GDPR compliant?', 'Processing stays in Germany and you remain in control. We plan data protection from the start, including a data processing agreement. This does not replace a legal review of your specific case.' ),
				array( 'How long does it take?', 'A first prototype is usually ready within a few weeks. We then extend the AI step by step.' ),
			),
			'cta_h2'    => 'What are you waiting for?',
			'cta_text'  => 'The initial consultation is free and non-binding. We show you which tasks your own AI can take over in your business.',
			'cta_main'  => 'Book a consultation',
			'cta_mail'  => 'Send an email',
			'home_more' => '',
			'about_h2'  => 'About Albato SoftIT',
			'about'     => 'Albato SoftIT is the IT company of Dong Yang, a graduate computer scientist (Diplom-Informatiker, TU Dortmund), based in Dortmund, Germany. He has developed software since 2007 and delivered more than 20 projects for insurers, banks, federal authorities, healthcare and retail. We work remotely for clients in Germany, Austria and Switzerland, in German, English and Chinese.',
			'contact_h2' => 'Tell us about your project',
		),
		'zh' => array(
			'eyebrow'   => '私有 AI · 面向小企业、中小企业和机构',
			'h1'        => '您自己的 AI，',
			'h1_accent' => '部署在德国的专属服务器上。',
			'lead'      => '还在等什么？现在就把繁琐的日常工作交给只属于您的 AI。我们根据您的业务流程量身定制，部署在德国的专属服务器上，云端或本地均可。',
			'btn_main'  => '免费咨询',
			'btn_more'  => '了解流程',
			'trust'     => array( '数据留在德国', '不用您的数据训练模型', '包含运行和维护' ),
			'visual'    => array(
				'label'  => 'private-ai://您的企业',
				'status' => '在线',
				'inputs' => array( '邮件', '报价', '票据' ),
				'server' => 'AI 服务器',
				'where'  => '德国数据中心',
				'checks' => array(
					array( '模型运行在您的服务器上', '不向美国服务传输数据' ),
					array( '已接入您的业务知识', '手册、模板、合同' ),
					array( '监控和备份已开启', '每晚自动备份' ),
				),
			),
			'why_eye'   => '为什么要有自己的 AI',
			'why_h2'    => '安全、量身定制、随时可用',
			'why'       => array(
				array( 'shield', '数据安全，留在自己手里', 'AI 运行在德国数据中心的专属服务器上，或直接放在您的办公室。客户数据不会交给美国厂商，也不会被用来训练别人的模型。' ),
				array( 'sliders', '为您的企业量身定制', '我们接入您的文档、模板和专业术语，AI 的回答就像一位熟悉业务的同事。' ),
				array( 'pulse', '不用再担心宕机', '您的 AI 不依赖 ChatGPT 等公共服务。我们全天候监控服务器，负责更新和数据备份。' ),
				array( 'bolt', '工作效率提升数倍', '回复邮件、撰写报价、录入票据、查找资料。过去要几个小时的工作，现在几分钟就能完成。' ),
			),
			'who_eye'   => '适合谁',
			'who_h2'    => '适合想节省时间、保护数据的企业和机构',
			'who'       => array(
				array( 'wrench', '手工业和服务业', '根据笔记生成报价，回复客户咨询，准备预约。' ),
				array( 'scale', '诊所和律师事务所', '预先分拣往来信件，总结文件，敏感数据不出门。' ),
				array( 'building', '中小企业', '从手册和合同中查找信息，生成报告，录入票据。' ),
				array( 'people', '协会、社团和公共机构', '回复会员和市民的咨询，撰写会议纪要，检查表格。' ),
			),
			'opt_eye'   => '云端或本地',
			'opt_h2'    => '由您决定 AI 运行在哪里',
			'opt'       => array(
				array( 'server', '德国专属云服务器', '德国数据中心里只为您保留的服务器。启动快，无需自购硬件。' ),
				array( 'office', '本地部署在您的办公室', 'AI 服务器放在您的场所，数据不离开您的网络。' ),
			),
			'how_eye'   => '流程',
			'how_h2'    => '三步拥有自己的 AI',
			'how'       => array(
				array( '免费初次咨询', '我们先了解您的需求，找出 AI 最能为您节省时间的工作。' ),
				array( '在德国部署', '我们选择模型和服务器，接入您的数据，并与您的团队一起测试。第一个原型通常几周内完成。' ),
				array( '运行与持续优化', '更新、监控、备份和技术支持一站式服务，您只需专注于客户。' ),
			),
			'tech_eye'  => '技术',
			'tech_text' => '我们使用性能强大的开源模型，运行时不连接任何第三方服务。',
			'faq_h2'    => '常见问题',
			'faq'       => array(
				array( '自己的 AI 要花多少钱？', '取决于需求范围和服务器配置。初次咨询后，您会收到一份免费、无约束力的报价。我们自己也用 AI 工作，团队精简，所以费用更低。' ),
				array( '私有 AI 能和 ChatGPT 一样好吗？', '针对您的具体工作，往往可以。Llama、Mistral、Qwen 等开源模型已经非常强大，结合您自己的数据，回答更贴合业务。' ),
				array( '需要自己买硬件吗？', '不需要。起步用德国的云服务器就够了。如果需要，之后也可以部署到您的本地。' ),
				array( '能符合 DSGVO（欧盟数据保护条例）吗？', '数据处理留在德国，控制权在您手里。我们从一开始就把数据保护考虑进去，包括数据处理协议（AVV）。具体情况仍建议做法律审查。' ),
				array( '需要多长时间？', '第一个原型通常几周内完成，之后逐步扩展。' ),
			),
			'cta_h2'    => '还在犹豫什么？',
			'cta_text'  => '现在就联系我们。初次咨询免费且无约束力，我们会告诉您，在您的企业里哪些工作可以交给自己的 AI。',
			'cta_main'  => '预约咨询',
			'cta_mail'  => '发送邮件',
			'home_more' => '',
			'about_h2'  => '关于 Albato SoftIT',
			'about'     => 'Albato SoftIT 是 Dong Yang 创办的 IT 公司，位于德国多特蒙德。Dong Yang 毕业于多特蒙德工业大学计算机专业（Diplom-Informatiker），自 2007 年起从事软件开发，为保险、银行、联邦机构、医疗和零售行业完成了 20 多个项目。我们用德语、英语和中文，为德国、奥地利和瑞士的客户远程提供服务。',
			'contact_h2' => '告诉我们您的需求',
		),
	);
	return isset( $t[ $lang ] ) ? $t[ $lang ] : $t['de'];
}

/**
 * Hero visual: a private AI server in Germany (inline SVG plus translatable text).
 *
 * @param string $lang Language.
 */
function albato_pk_visual( $lang = 'de' ) {
	$v    = albato_pk_text( $lang )['visual'];
	$html = '<figure class="al-pkv al-card al-card--glass" aria-hidden="true">';
	$html .= '<div class="al-pkv__bar"><span class="al-mono">' . esc_html( $v['label'] ) . '</span><span class="al-pkv__status"><span class="al-dot"></span>' . esc_html( $v['status'] ) . '</span></div>';
	$html .= '<div class="al-pkv__stage">';
	$html .= '<ul class="al-pkv__inputs">';
	foreach ( $v['inputs'] as $i => $in ) {
		$icon  = array( 'mail', 'doc', 'receipt' )[ $i % 3 ];
		$html .= '<li class="al-pkv__chip" style="--i:' . (int) $i . '">' . albato_icon( $icon, 16 ) . '<span>' . esc_html( $in ) . '</span></li>';
	}
	$html .= '</ul>';
	$html .= '<svg class="al-pkv__svg" viewBox="0 0 300 220" fill="none">'
		. '<defs><linearGradient id="alpkv-g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1A2233"/><stop offset="1" stop-color="#0E131D"/></linearGradient>'
		. '<radialGradient id="alpkv-glow" cx="0.5" cy="0.5" r="0.5"><stop offset="0" stop-color="#2EE6F2" stop-opacity=".35"/><stop offset="1" stop-color="#2EE6F2" stop-opacity="0"/></radialGradient></defs>'
		. '<ellipse cx="190" cy="118" rx="110" ry="96" fill="url(#alpkv-glow)"/>'
		. '<path class="al-pkv__flow" d="M8 46 C 70 46, 80 80, 132 92"/><path class="al-pkv__flow" d="M8 110 C 70 110, 90 110, 132 112" style="animation-delay:-.6s"/><path class="al-pkv__flow" d="M8 174 C 70 174, 80 140, 132 132" style="animation-delay:-1.2s"/>'
		. '<g transform="translate(132 38)">'
		. '<rect x="0" y="0" width="116" height="40" rx="9" fill="url(#alpkv-g)" stroke="rgba(46,230,242,.45)"/><rect x="0" y="48" width="116" height="40" rx="9" fill="url(#alpkv-g)" stroke="rgba(46,230,242,.45)"/><rect x="0" y="96" width="116" height="40" rx="9" fill="url(#alpkv-g)" stroke="rgba(46,230,242,.45)"/>'
		. '<circle class="al-pkv__led" cx="16" cy="20" r="3.5"/><circle class="al-pkv__led" cx="16" cy="68" r="3.5" style="animation-delay:-.7s"/><circle class="al-pkv__led" cx="16" cy="116" r="3.5" style="animation-delay:-1.4s"/>'
		. '<path d="M30 15h40M30 25h28M30 63h46M30 73h22M30 111h36M30 121h30" stroke="rgba(233,237,245,.28)" stroke-width="3" stroke-linecap="round"/>'
		. '<path d="M86 12v16M93 12v16M100 12v16M86 60v16M93 60v16M100 60v16M86 108v16M93 108v16M100 108v16" stroke="rgba(233,237,245,.14)" stroke-width="3" stroke-linecap="round"/>'
		. '</g>'
		. '<g transform="translate(226 112)"><path d="M24 2l20 8v15c0 12-8.4 22-20 25.5C12.4 47 4 37 4 25V10z" fill="#0B0E15" stroke="#2EE6F2" stroke-width="2.2"/><rect x="16" y="22" width="16" height="12" rx="2.5" fill="#2EE6F2"/><path d="M19 22v-3.5a5 5 0 0 1 10 0V22" stroke="#2EE6F2" stroke-width="2.4"/></g>'
		. '<text x="190" y="26" text-anchor="middle" class="al-pkv__t-server">' . esc_html( $v['server'] ) . '</text>'
		. '</svg>';
	$html .= '</div>';
	$html .= '<p class="al-pkv__where"><span class="al-flag" aria-hidden="true"></span>' . esc_html( $v['where'] ) . '</p>';
	$html .= '<ol class="al-pkv__checks">';
	foreach ( $v['checks'] as $c ) {
		$html .= '<li class="al-console__row"><span>✓</span><span><strong>' . esc_html( $c[0] ) . '</strong><small>' . esc_html( $c[1] ) . '</small></span></li>';
	}
	$html .= '</ol></figure>';
	return $html;
}

/**
 * Hero section (home page, Private KI page, landing pages).
 *
 * @param string $lang    Language.
 * @param string $context home|page|landing.
 */
function albato_pk_hero( $lang = 'de', $context = 'home' ) {
	$t    = albato_pk_text( $lang );
	$main = 'landing' === $context ? '#kontakt' : '/kontakt/';
	$more = 'home' === $context ? '/leistungen/private-ki/' : '#ablauf';

	$html  = '<canvas class="al-hero__canvas" aria-hidden="true"></canvas><canvas class="al-hero__fx" aria-hidden="true"></canvas><div class="al-hero__glow" aria-hidden="true"></div>';
	$html .= '<div class="alignwide al-pk-hero">';
	$html .= '<div class="al-pk-hero__main">';
	if ( 'page' === $context ) {
		$html .= albato_crumbs( array( array( 'Leistungen', '/leistungen/' ), array( 'Private KI', null ) ) );
	}
	$html .= '<p class="al-mono al-eyebrow">' . esc_html( $t['eyebrow'] ) . '</p>';
	$html .= '<h1 class="al-pk-hero__title">' . esc_html( $t['h1'] ) . ' <span class="al-accent">' . esc_html( $t['h1_accent'] ) . '</span></h1>';
	$html .= '<p class="al-lead al-pk-hero__lead">' . esc_html( $t['lead'] ) . '</p>';
	$html .= '<div class="al-actions">' . albato_button( $t['btn_main'], $main ) . albato_button( $t['btn_more'], $more, 'ghost' ) . '</div>';
	$html .= '<ul class="al-pk-trust">';
	foreach ( $t['trust'] as $tr ) {
		$html .= '<li>' . albato_icon( 'check', 16 ) . '<span>' . esc_html( $tr ) . '</span></li>';
	}
	$html .= '</ul></div>';
	$html .= '<div class="al-pk-hero__visual">' . albato_pk_visual( $lang ) . '</div>';
	$html .= '</div>';
	return albato_section( $html, 'al-hero al-pk-hero-section' );
}

/**
 * Icon cards.
 *
 * @param array  $items [[icon, title, text], ...].
 * @param string $mod   Modifier class.
 */
function albato_pk_cards( $items, $mod = '' ) {
	$html = '<ul class="alignwide al-pk-cards' . ( $mod ? ' al-pk-cards--' . esc_attr( $mod ) : '' ) . '" style="--al-cols:' . count( $items ) . '">';
	foreach ( $items as $it ) {
		$html .= '<li class="al-card al-pk-card al-reveal"><span class="al-pk-card__icon">' . albato_icon( $it[0], 26 ) . '</span><h3>' . esc_html( $it[1] ) . '</h3><p>' . esc_html( $it[2] ) . '</p></li>';
	}
	$html .= '</ul>';
	return $html;
}

/**
 * Plain heading for landing pages (albato_heading() decodes entities and is German-only safe too).
 *
 * @param string $eyebrow Eyebrow.
 * @param string $h2      Heading.
 * @param string $text    Text.
 */
function albato_pk_heading( $eyebrow, $h2, $text = '' ) {
	return albato_heading( $eyebrow, $h2, $text );
}

/**
 * Content sections below the hero.
 *
 * @param string $lang    Language.
 * @param string $context home|page|landing.
 */
function albato_pk_sections( $lang = 'de', $context = 'page' ) {
	$t   = albato_pk_text( $lang );
	$out = '';

	// Why.
	$out .= albato_section( albato_pk_heading( $t['why_eye'], $t['why_h2'] ) . albato_pk_cards( $t['why'] ), 'al-section al-pk-why', 'vorteile' );

	// Who.
	$who  = albato_pk_heading( $t['who_eye'], $t['who_h2'] ) . albato_pk_cards( $t['who'], 'who' );
	if ( 'home' === $context ) {
		$who .= '<p class="alignwide al-pk-more"><a class="al-btn al-btn--ghost" href="/leistungen/private-ki/">' . esc_html( $t['home_more'] ) . ' →</a></p>';
		return $out . albato_section( $who, 'al-section al-section--alt al-pk-who', 'zielgruppen' );
	}
	$out .= albato_section( $who, 'al-section al-section--alt al-pk-who', 'zielgruppen' );

	// Options.
	$out .= albato_section( albato_pk_heading( $t['opt_eye'], $t['opt_h2'] ) . albato_pk_cards( $t['opt'], 'opt' ), 'al-section al-pk-opt', 'optionen' );

	// How.
	$out .= albato_section( albato_pk_heading( $t['how_eye'], $t['how_h2'] ) . albato_steps_html( $t['how'] ), 'al-section al-section--alt', 'ablauf' );

	// Tech.
	$tech = albato_services()['private-ki']['tech'];
	$chip = '<div class="alignwide al-pk-tech al-reveal"><p class="al-mono al-eyebrow">' . esc_html( $t['tech_eye'] ) . '</p><p>' . esc_html( $t['tech_text'] ) . '</p><ul class="al-chips">';
	foreach ( $tech as $tc ) {
		$chip .= '<li class="al-chip">' . esc_html( $tc ) . '</li>';
	}
	$chip .= '</ul></div>';
	$out  .= albato_section( $chip, 'al-section al-section--tight' );

	// About (landing pages only).
	if ( 'landing' === $context && $t['about'] ) {
		$about = '<div class="alignwide al-pk-about al-reveal"><img src="' . esc_url( get_template_directory_uri() . '/assets/img/dong-yang.jpg' ) . '" alt="Dong Yang" width="160" height="160" loading="lazy"><div><h2>' . esc_html( $t['about_h2'] ) . '</h2><p>' . esc_html( $t['about'] ) . '</p></div></div>';
		$out  .= albato_section( $about, 'al-section al-section--alt', 'ueber-uns' );
	}

	// FAQ.
	$out .= albato_section( albato_pk_heading( 'FAQ', $t['faq_h2'] ) . albato_faq( $t['faq'] ), 'al-section', 'faq' );

	// Contact.
	if ( 'landing' === $context ) {
		$email = albato_contact_email();
		$side  = '<div class="al-pk-contact__text"><h2>' . esc_html( $t['contact_h2'] ) . '</h2><p>' . esc_html( $t['cta_text'] ) . '</p><p><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></p></div>';
		$out  .= albato_section( '<div class="alignwide al-pk-contact">' . $side . albato_inquiry_form( $lang ) . '</div>', 'al-section al-section--alt', 'kontakt' );
		return $out;
	}

	$out .= albato_pk_cta( $lang );
	return $out;
}

/**
 * Closing call to action in the given language.
 *
 * @param string $lang Language.
 */
function albato_pk_cta( $lang = 'de' ) {
	$t     = albato_pk_text( $lang );
	$email = albato_contact_email();
	$main  = 'de' === $lang ? '/kontakt/' : '#kontakt';
	$html  = '<div class="alignwide al-cta-band al-reveal">';
	$html .= '<div class="al-cta-band__text"><h2>' . esc_html( $t['cta_h2'] ) . '</h2><p>' . esc_html( $t['cta_text'] ) . '</p></div>';
	$html .= '<div class="al-actions">' . albato_button( $t['cta_main'], $main ) . albato_button( $t['cta_mail'], 'mailto:' . $email, 'ghost' ) . '</div>';
	$html .= '</div>';
	return albato_section( $html, 'al-section al-section--cta' );
}

/**
 * In-page menu for the English and Chinese landing pages.
 *
 * @param string $lang Language (en|zh).
 * @return string HTML.
 */
function albato_pk_menu( $lang ) {
	$items = array(
		'en' => array(
			'vorteile'    => 'Benefits',
			'zielgruppen' => 'Who it is for',
			'optionen'    => 'Options',
			'ablauf'      => 'How it works',
			'ueber-uns'   => 'About us',
			'faq'         => 'FAQ',
		),
		'zh' => array(
			'vorteile'    => '优势',
			'zielgruppen' => '适用对象',
			'optionen'    => '部署方式',
			'ablauf'      => '合作流程',
			'ueber-uns'   => '关于我们',
			'faq'         => '常见问题',
		),
	);
	if ( empty( $items[ $lang ] ) ) {
		return '';
	}
	$label = 'zh' === $lang ? '页面导航' : 'Page navigation';
	$html  = '<nav class="al-pagenav" aria-label="' . esc_attr( $label ) . '"><ul>';
	foreach ( $items[ $lang ] as $id => $text ) {
		$html .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( $text ) . '</a></li>';
	}
	$html .= '</ul></nav>';
	return $html;
}

/**
 * Small language switch for headers.
 *
 * @param string $current Current language.
 * @param bool   $pk      Link to the Private KI page of each language (else the home page).
 */
function albato_lang_switch( $current = 'de', $pk = false ) {
	$labels = array( 'de' => 'Sprache', 'en' => 'Language', 'zh' => '语言' );
	$html   = '<nav class="al-lang" aria-label="' . esc_attr( $labels[ $current ] ) . '">';
	foreach ( albato_languages() as $code => $l ) {
		$url   = $pk ? $l['pk'] : $l['url'];
		$cur   = $code === $current ? ' aria-current="true"' : '';
		$html .= '<a href="' . esc_url( $url ) . '" lang="' . esc_attr( $l['html'] ) . '" hreflang="' . esc_attr( $l['html'] ) . '"' . $cur . '>' . esc_html( $l['label'] ) . '</a>';
	}
	$html .= '</nav>';
	return $html;
}

/* ------------------------------------------------------------------------
 * Language plumbing: html lang, hreflang, header placeholder.
 * --------------------------------------------------------------------- */

add_filter(
	'language_attributes',
	function ( $output ) {
		if ( is_admin() ) {
			return $output;
		}
		$lang = albato_lang();
		if ( 'de' === $lang ) {
			return $output;
		}
		$code = albato_languages()[ $lang ]['html'];
		return preg_replace( '/lang="[^"]*"/', 'lang="' . esc_attr( $code ) . '"', $output );
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! ( is_page( 'en' ) || is_page( 'zh' ) || is_page( 'private-ki' ) ) ) {
			return;
		}
		foreach ( albato_languages() as $l ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $l['html'] ), esc_url( home_url( $l['pk'] ) ) );
		}
		printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( home_url( '/leistungen/private-ki/' ) ) );
	},
	2
);

/**
 * Placeholders in HTML blocks: theme URL and language switch.
 */
add_filter(
	'render_block',
	function ( $content, $block ) {
		if ( 'core/html' !== $block['blockName'] || false === strpos( $content, '%%ALBATO_' ) ) {
			return $content;
		}
		$content = str_replace( '%%ALBATO_THEME%%', esc_url( get_template_directory_uri() ), $content );
		$content = str_replace( '%%ALBATO_VER%%', esc_attr( ALBATO_VERSION ), $content );
		if ( false !== strpos( $content, '%%ALBATO_LANG%%' ) ) {
			$lang    = albato_lang();
			$content = str_replace( '%%ALBATO_LANG%%', albato_lang_switch( $lang, 'de' !== $lang || is_page( 'private-ki' ) ), $content );
		}
		return $content;
	},
	9,
	2
);
