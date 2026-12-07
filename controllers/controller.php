<?php

require_once dirname(__DIR__) . '/config/refresh.php'; // $$$$$ Load the shared production refresh feature flag.

class controller
{
	protected $glob;
	private $lang;
	private $db;
	private $smtp_mail;
	private $smtp_server;
	private $smtp_pass;
	private $smtp_port;
	private $refreshProductionMode = false; // $$$$$ Tracks production rendering without changing preview-route behavior.
	protected $auth = ['myride', 'logout', 'ridedetail', 'logout'];
	protected $outauth = ['signin', 'dsignin', 'driverregister', 'signup', 'thankyou', 'forget'];
	public function __construct()
	{
		global $CCpu, $Main, $db, $templates, $pageData, $defaultLinks, $Db;
		$this->glob['CCpu'] = $CCpu;
		$this->glob['Main'] = $Main;
		$this->glob['Db'] = $db;
		$this->glob['templates'] = $templates;
		$this->glob['pageData'] = $pageData;
		$this->glob['defaultLinks'] = $defaultLinks;
		$this->lang = $CCpu->lang;
		$this->db = $db;
		$this->cdb = $Db;
		$this->smtp_mail = $GLOBALS['ar_define_settings']['SMTP_MAIL'];
		$this->smtp_server = $GLOBALS['ar_define_settings']['SMTP_SERVER'];
		$this->smtp_pass = $GLOBALS['ar_define_settings']['SMTP_PASS'];
		$this->smtp_port = $GLOBALS['ar_define_settings']['SMTP_PORT'];
		if (in_array($pageData['template'], $this->auth)) {
			if (!isset($_SESSION['user'])) {
				header('location:' . $defaultLinks["signin"]);
			}
		}

		if (in_array($pageData['template'], $this->outauth)) {
			if (isset($_SESSION['user'])) {
				if (!isset($_SESSION['type_reservation'])) {
					header('location:' . $defaultLinks["myride"]);
				} else if (!isset($_SESSION['select_car'])) {
					header('location:' . $defaultLinks["carselect"]);
				}
			}
		}

		// $$$$$ REFRESH PRODUCTION CONTEXT START
		// Production refresh actions retain their CPU template names, so establish
		// the rendering context before preloading their shared navigation data.
		$productionRefreshTemplates = ['home', 'airport', 'services', 'destinations', 'morecity', 'footercity', 'intercity', 'carselect', ]; // $$$$$ Booking step 2 joins the refreshed production renderers.
		$this->refreshProductionMode = GRANDLANE_REFRESH_ENABLED
			&& in_array((string) ($pageData['template'] ?? ''), $productionRefreshTemplates, true);
		// $$$$$ REFRESH LEGACY SHARED SHELL START
		// Keep legacy page renderers and business logic intact while allowing their
		// shared partials to opt into the production refresh header and footer.
		$currentTemplate = (string) ($pageData['template'] ?? '');
		$legacyRefreshShellEnabled = GRANDLANE_REFRESH_ENABLED
			&& function_exists('grandlane_refresh_legacy_blue_templates')
			&& in_array($currentTemplate, grandlane_refresh_legacy_blue_templates(), true);
		$GLOBALS['grandlaneRefreshShellEnabled'] = $legacyRefreshShellEnabled;
		$GLOBALS['grandlaneRefreshProductionMode'] = $this->refreshProductionMode || $legacyRefreshShellEnabled; // $$$$$ Keep refreshed legacy-shell links on real localized production routes.
		// $$$$$ REFRESH LEGACY SHARED SHELL END

		// $$$$$ Preload refresh-shell navigation in the controller so shared header/footer templates contain no SQL or URL-domain transformations.
		$refreshTemplates = ['home-figma-test', 'airport-refresh-test', 'services-refresh-test', 'destinations-refresh-test', 'cities-refresh-test', 'city-refresh-test', 'intercity-refresh-test', 'fleet-refresh-test', 'carselect-refresh-test']; // $$$$$ Intercity staging and the fleet refresh share the controller-preloaded navigation shell, so both headers contain no SQL. Booking step 2 joins them.
		if ($this->refreshProductionMode || $legacyRefreshShellEnabled || in_array($currentTemplate, $refreshTemplates, true)) {
			$this->prepareRefreshShellData();
		}
		// $$$$$ REFRESH PRODUCTION CONTEXT END
	}

	// $$$$$ REFRESH PRODUCTION MODE HELPERS START
	private function refreshRobotsDirective(): string
	{
		return $this->refreshProductionMode ? 'index, follow' : 'noindex, follow';
	}

	private function buildProductionUrl(string $path): string
	{
		$path = trim($path);
		if ($path === '') {
			return '';
		}
		if (preg_match('~^https?://~i', $path)) {
			return $path;
		}

		return rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/' . ltrim($path, '/');
	}
	// $$$$$ REFRESH PRODUCTION MODE HELPERS END

	// $$$$$ Build localized refresh airport groups and footer services once per refresh request outside presentation templates.
	private function prepareRefreshShellData(): void
	{
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$airportPageId = (int) ($GLOBALS['writelink']['airport'] ?? 24);
		$airportRows = $this->cdb->getall("SELECT a.id, a.country_id, a.title__ AS title, country.name AS country_name, cpu.cpu AS production_cpu FROM ws_airports AS a LEFT JOIN country ON a.country_id=country.id INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . $airportPageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active=1 ORDER BY a.country_id, a.id ASC");
		$groups = [];
		foreach ($airportRows as $airport) {
			$key = 'country-' . (int) ($airport['country_id'] ?? 0);
			if (!isset($groups[$key])) {
				$groups[$key] = ['name' => (string) ($airport['country_name'] ?? ''), 'airports' => []];
			}
			$url = $this->buildAirportRefreshUrl((string) ($airport['production_cpu'] ?? ''));
			if ($url !== '') {
				$groups[$key]['airports'][] = ['title' => (string) ($airport['title'] ?? ''), 'url' => $url];
			}
		}
		$GLOBALS['refreshAirportGroups'] = array_values(array_filter($groups, static function (array $group): bool {
			return !empty($group['airports']); }));

		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$servicePageId = (int) ($GLOBALS['writelink']['service'] ?? 32);
		$serviceRows = $this->cdb->getall("SELECT a.id, a.title__ AS title, cpu.cpu AS production_cpu FROM ws_services AS a INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . $servicePageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active=1 AND a.top_service=1 ORDER BY a.sort DESC, a.id DESC");
		$GLOBALS['refreshFooterServices'] = array_map(static function (array $service) use ($baseUrl): array {
			return ['title' => (string) ($service['title'] ?? ''), 'url' => $baseUrl . '/' . ltrim((string) ($service['production_cpu'] ?? ''), '/')];
		}, $serviceRows);
	}

	public function sendemail()
	{
		// $attachemtents = ['driver'=>"an96x9ojil.jpg","license"=>"3_8_av7kn4.jpg","driver_id"=>"hygi1gti97.pdf","car_registration"=>"p55a9rx3xm.jpg"];
		// send_email_driver_reg(576,'123456789',$attachemtents);
		// die;
		send_email_new_reservation(863);
		// send_email_admin_reservation(813);
		// send_email_cancle(813);
		// send_email_admincancle(813);
		// send_email_reservation(812);
		die;
	}
	public function page404()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function thankyou()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function privacypolicy()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function cookie()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function terms()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function services()
	{
		// $$$$$ REFRESH PRODUCTION SERVICE ACTION START
		if ($this->refreshProductionMode) {
			return $this->renderProductionServiceRefresh();
		}
		// $$$$$ REFRESH PRODUCTION SERVICE ACTION END

		$query = "SELECT 			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id, 
			a.title_" . $this->lang . ",
			a.text_title_" . $this->lang . " as title,
			a.text_" . $this->lang . " as text,
			a.text1_title_" . $this->lang . " as title1,
			a.text1_" . $this->lang . " as text1,			
			a.text2_title_" . $this->lang . " as title2,
			a.text2_" . $this->lang . " as text2,			
			a.text3_title_" . $this->lang . " as title3,
			a.text3_" . $this->lang . " as text3,									
			a.text4_" . $this->lang . " as text4,									
			a.page_title_" . $this->lang . " AS page_title, 
			a.meta_d_" . $this->lang . " AS meta_d,
			a.meta_k_" . $this->lang . " AS meta_k,
			b.text_" . $this->lang . " as banner_text						
			FROM ws_services as a left join banner_text AS b on (a.id=b.page_id and b.page_type='service' and b.active='1') WHERE a.`id` = " . $this->glob['pageData']['elem_id'] . " and a.active='1'  LIMIT 1  ";
		$serviceData = mysqli_query($this->db, $query);
		if (mysqli_num_rows($serviceData) === 1) {
			$RealPAGE = mysqli_fetch_assoc($serviceData);

			$query = "SELECT 			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id, 
			a.title_" . $this->lang . " as title 
			FROM ws_airports as a where a.active='1' and a.top_airport='1'";

			$airportData = $this->cdb->getall($query);

			return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'page_data' => $RealPAGE, 'topairport' => $airportData]);
		} else {
			return json_encode(array('type' => '404'));
		}
	}

	public function booknow()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function home()
	{
		// $$$$$ REFRESH PRODUCTION HOME ACTION START
		if ($this->refreshProductionMode) {
			return $this->homefigmatest();
		}
		// $$$$$ REFRESH PRODUCTION HOME ACTION END

		$query = "SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage , a.title__ AS title , a.text__ AS text , a.id, b.title__ as title_category,c.title__ as title_class FROM ws_cars a left join ws_lists_elements b on a.category_id=b.id left join ws_lists_elements c on a.class_id=c.id  WHERE a.active=1 ORDER BY a.sort DESC";
		$cars = $this->cdb->getall($query);

		$query = "SELECT 			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id, 
			a.title_" . $this->lang . " as title 
			FROM ws_airports as a where a.active='1' and a.top_airport='1'";
		$airportData = $this->cdb->getall($query);

		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks'], 'cars' => $cars, 'topairport' => $airportData]);
	}

	// $$$$$
	private function resolveRefreshContentDefinition(array $definition): array
	{
		// $$$$$ Merge cross-page labels first so each refresh page can override a shared term when required.
		$sharedConfigPath = dirname(__DIR__) . '/config/refresh-shared-content.php';
		$sharedDefinition = is_file($sharedConfigPath) ? require $sharedConfigPath : ['terms' => []];
		$definition['terms'] = array_merge($sharedDefinition['terms'] ?? [], $definition['terms'] ?? []);

		// $$$$$ Resolve dashboard dictionary values and retain language-specific fallbacks when a term is not populated.
		$dictionary = $GLOBALS['ar_define_langterms'] ?? [];
		foreach ($definition['terms'] as $key => $term) {
			$code = $term['code'] ?? '';
			$value = $code !== '' ? ($dictionary[$code] ?? '') : '';
			$localizedFallback = $term['fallbacks'][$this->lang] ?? ($term['fallback'] ?? '');
			$definition['terms'][$key]['value'] = trim((string) $value) !== '' ? $value : $localizedFallback;
		}

		return $definition;
	}

	private function getHomeRefreshContentDefinition()
	{
		// $$$$$ Keep the redesign's fixed-copy and repeatable-source contract outside the template.
		$configPath = dirname(__DIR__) . '/config/home-refresh-content.php';
		if (!is_file($configPath)) {
			return ['terms' => [], 'repeaters' => [], 'experience_fallback' => []];
		}

		// $$$$$ Home uses the same shared refresh labels as airport and future redesigned pages.
		return $this->resolveRefreshContentDefinition(require $configPath);
	}

	private function getHomeRefreshData()
	{
		// $$$$$ Read all reusable homepage repeaters through CDb so __ fields follow the active language.
		$content = $this->getHomeRefreshContentDefinition();
		$serviceLimit = max(1, (int) ($content['repeaters']['services']['limit'] ?? 4));
		$journeyHighlightLimit = max(1, (int) ($content['repeaters']['journey_highlights']['limit'] ?? 6)); // $$$$$ Dashboard-managed zigzag limit.
		$cityLimit = max(1, (int) ($content['repeaters']['cities']['limit'] ?? 12));
		$faqLimit = max(1, (int) ($content['repeaters']['faqs']['limit'] ?? 4));
		$articleLimit = max(1, (int) ($content['repeaters']['articles']['limit'] ?? 3));

		$services = $this->cdb->getall("SELECT id, title__ AS title, text__ AS text, text1_file, text1_file_alt, text2_file, text2_file_alt, text3_file, text3_file_alt, text4_file, text4_file_alt FROM ws_services WHERE active=1 AND our_service=1 ORDER BY sort DESC, id DESC LIMIT " . $serviceLimit);
		foreach ($services as &$service) {
			$service['url'] = $this->glob['CCpu']->writelink($GLOBALS['writelink']['service'] ?? 32, $service['id']);
			$service['schema_url'] = $service['url']; // $$$$$ Preserve the localized production URL for indexed homepage structured data.
			$service['staged_url'] = $this->buildServiceRefreshUrl((string) $service['url']); // $$$$$ Supply an explicit localized named staging route for the homepage refresh cards.
			$serviceFile = $service['text1_file'] ?: ($service['text2_file'] ?: ($service['text3_file'] ?: $service['text4_file']));
			$service['image_url'] = $serviceFile ? $GLOBALS['uploadserviceurl'] . $serviceFile : '';
			$service['image_alt'] = $service['text1_file_alt'] ?: ($service['text2_file_alt'] ?: ($service['text3_file_alt'] ?: ($service['text4_file_alt'] ?: $service['title'])));
		}
		unset($service);
		$services = array_values(array_filter($services, static function (array $service): bool {
			return !empty($service['staged_url']); // $$$$$ Do not render a staged service card when its active language has no named production slug.
		}));

		// $$$$$ Journey Highlights use localized columns with English field fallback for incomplete translations.
		$journeyHighlights = $this->cdb->getall("SELECT id, image, image_side,
				COALESCE(NULLIF(eyebrow__, ''), eyebrow_en) AS eyebrow,
				COALESCE(NULLIF(title__, ''), title_en) AS title,
				COALESCE(NULLIF(description__, ''), description_en) AS description,
				COALESCE(NULLIF(bullet_1__, ''), bullet_1_en) AS bullet_1,
				COALESCE(NULLIF(bullet_2__, ''), bullet_2_en) AS bullet_2,
				COALESCE(NULLIF(bullet_3__, ''), bullet_3_en) AS bullet_3,
				COALESCE(NULLIF(image_alt__, ''), image_alt_en) AS image_alt
				FROM ws_home_journey_highlights WHERE active=1 ORDER BY sort DESC, id ASC LIMIT " . $journeyHighlightLimit);
		foreach ($journeyHighlights as &$journeyHighlight) {
			$journeyHighlight['image_url'] = !empty($journeyHighlight['image']) ? $GLOBALS['weburl'] . 'upload/home-journey-highlights/' . $journeyHighlight['image'] : '';
		}
		unset($journeyHighlight);

		$cities = $this->cdb->getall("SELECT id, title__ AS title, top_city FROM ws_footer_cities WHERE active=1 ORDER BY top_city DESC, sort DESC, id DESC LIMIT " . $cityLimit);
		foreach ($cities as &$city) {
			$city['url'] = $this->glob['CCpu']->writelink($GLOBALS['writelink']['city'] ?? 23, $city['id']);
		}
		unset($city);

		$faqs = $this->cdb->getall("SELECT id, title__ AS title, text__ AS text FROM ws_footer_faq WHERE active=1 ORDER BY sort DESC, id ASC LIMIT " . $faqLimit);

		$articles = $this->cdb->getall("SELECT a.id, a.title__ AS title, a.page_title__ AS page_title, COALESCE(NULLIF(a.preview__, ''), a.text__) AS summary, a.image, a.date, b.cpu FROM ws_news AS a LEFT JOIN ws_cpu AS b ON (b.elem_id=a.id AND b.page_id=25 AND b.lang='" . $this->lang . "') WHERE a.active=1 ORDER BY a.date DESC, a.id DESC LIMIT " . $articleLimit);
		foreach ($articles as &$article) {
			$article['url'] = !empty($article['cpu']) ? $GLOBALS['weburl'] . ltrim($article['cpu'], '/') : ($this->glob['defaultLinks']['blog'] ?? '#');
			$article['image_url'] = !empty($article['image']) ? $GLOBALS['blogurl'] . $article['image'] : '';
		}
		unset($article);

		// $$$$$ Load every active Swiss airport that has a localized route for the new homepage slider.
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$airportPageId = (int) ($GLOBALS['writelink']['airport'] ?? 24);
		$swissAirports = $this->cdb->getall("SELECT
				a.id, a.title__ AS title, a.image,
				a.text1_file, a.text2_file, a.text3_file, a.text4_file,
				a.text1_file_alt, a.text2_file_alt, a.text3_file_alt, a.text4_file_alt,
				cpu.cpu AS production_cpu
				FROM ws_airports AS a
				INNER JOIN country AS c ON c.id=a.country_id
				INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . $airportPageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>''
				WHERE a.active=1 AND LOWER(TRIM(c.name))='switzerland'
				ORDER BY a.sort DESC, a.id ASC");
		foreach ($swissAirports as &$swissAirport) {
			$imageFile = (string) (($swissAirport['image'] ?? '') ?: (($swissAirport['text1_file'] ?? '') ?: (($swissAirport['text2_file'] ?? '') ?: (($swissAirport['text3_file'] ?? '') ?: ($swissAirport['text4_file'] ?? '')))));
			$imageAlt = (string) (($swissAirport['text1_file_alt'] ?? '') ?: (($swissAirport['text2_file_alt'] ?? '') ?: (($swissAirport['text3_file_alt'] ?? '') ?: (($swissAirport['text4_file_alt'] ?? '') ?: ($swissAirport['title'] ?? '')))));
			$swissAirport['url'] = $this->buildAirportRefreshUrl((string) ($swissAirport['production_cpu'] ?? ''));
			$swissAirport['image_url'] = $imageFile !== '' ? $GLOBALS['uploadairporturl'] . $imageFile : '';
			$swissAirport['image_alt'] = $imageAlt;
		}
		unset($swissAirport);
		$swissAirports = array_values(array_filter($swissAirports, static function (array $airport): bool {
			return trim((string) ($airport['title'] ?? '')) !== '' && trim((string) ($airport['url'] ?? '')) !== '';
		}));

		return [
			'homeContent' => $content,
			'homeServices' => $services,
			'homeJourneyHighlights' => $journeyHighlights,
			'homeCities' => $cities,
			'homeFaqs' => $faqs,
			'homeArticles' => $articles,
			'homeSwissAirports' => $swissAirports, // $$$$$ Keep the complete Swiss-airport collection independent from the retained top-airport dataset.
			// $$$$$ Preserve the current visual experience slides until their dedicated admin repeater is implemented.
			'homeExperience' => $content['experience_fallback'] ?? [],
		];
	}

	private function getAirportRefreshContentDefinition()
	{
		// $$$$$ Airport refresh fixed copy follows the same config/dictionary contract as home refresh.
		$configPath = dirname(__DIR__) . '/config/airport-refresh-content.php';
		if (!is_file($configPath)) {
			return ['terms' => [], 'reviews' => []];
		}

		// $$$$$ Airport inherits shared navigation and booking labels before resolving its own content.
		$definition = $this->resolveRefreshContentDefinition(require $configPath);
		$dictionary = $GLOBALS['ar_define_langterms'] ?? [];
		foreach (($definition['reviews'] ?? []) as $key => $review) {
			$code = $review['text_code'] ?? '';
			$value = $code !== '' ? ($dictionary[$code] ?? '') : '';
			$definition['reviews'][$key]['text'] = trim((string) $value) !== '' ? $value : ($review['fallback'] ?? '');
		}

		return $definition;
	}

	private function resolveAirportRefreshId($identifier): int
	{
		// $$$$$ Resolve only an explicit airport ID or current-language production slug; invalid test URLs must not display fallback content.
		$identifier = trim(rawurldecode((string) $identifier), " \t\n\r\0\x0B/");
		if ($identifier === '' || strpos($identifier, '/') !== false) {
			return 0;
		}
		if ($identifier !== '' && ctype_digit($identifier)) {
			return (int) $identifier;
		}

		$safeIdentifier = mysqli_real_escape_string($this->db, $identifier);
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$cpu = $this->cdb->getone("SELECT elem_id FROM ws_cpu WHERE page_id=" . (int) ($GLOBALS['writelink']['airport'] ?? 24) . " AND lang='" . $safeLang . "' AND SUBSTRING_INDEX(TRIM(BOTH '/' FROM cpu), '/', -1)='" . $safeIdentifier . "' LIMIT 1");
		if (!empty($cpu['elem_id'])) {
			return (int) $cpu['elem_id'];
		}

		return 0;
	}

	private function getAirportRefreshPreferredUrl(int $airportId): string
	{
		// $$$$$ Canonicalize test routes to the current-language production slug while retaining a temporary refresh namespace.
		$airportPageId = (int) ($GLOBALS['writelink']['airport'] ?? 24);
		$productionPaths = $this->glob['CCpu']->getURLs($airportPageId, $airportId);
		$productionPath = (string) ($productionPaths[$this->lang] ?? '');
		$preferredUrl = $this->buildAirportRefreshUrl($productionPath);
		if ($preferredUrl === '') {
			return '';
		}
		$queryString = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));

		return $preferredUrl . ($queryString !== '' ? '?' . $queryString : '');
	}

	private function buildAirportRefreshUrl(string $productionPath): string
	{
		// $$$$$ REFRESH PRODUCTION AIRPORT URL START
		// The refreshed header is also production output when it is mounted on a
		// legacy page body, even though that body's renderer remains legacy.
		if ($this->refreshProductionMode || !empty($GLOBALS['grandlaneRefreshShellEnabled'])) { // $$$$$ Prevent airport-refresh-test links in legacy-page destination dropdowns.
			return $this->buildProductionUrl($productionPath);
		}
		// $$$$$ REFRESH PRODUCTION AIRPORT URL END

		// $$$$$ Refreshed internal links use the localized production slug directly instead of relying on numeric redirect hops.
		$productionSlug = basename(trim((string) parse_url($productionPath, PHP_URL_PATH), '/'));
		if ($productionSlug === '') {
			return '';
		}

		$languagePrefix = $this->lang !== $this->glob['CCpu']->mainLang ? rawurlencode($this->lang) . '/' : '';
		$preferredPath = '/' . $languagePrefix . 'airport-refresh-test/' . rawurlencode(rawurldecode($productionSlug)) . '/';

		return rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . $preferredPath;
	}

	private function normalizeRefreshLegacyContent(array $blocks): array
	{
		// $$$$$ Shared rich-text normalization preserves record content while removing presentation that conflicts with refreshed detail layouts.
		$normalizedBlocks = [];

		foreach ($blocks as $block) {
			$body = trim((string) ($block['body'] ?? ''));
			if ($body === '' || !class_exists('DOMDocument')) {
				$normalizedBlocks[] = $block;
				continue;
			}

			$document = new DOMDocument('1.0', 'UTF-8');
			$previousErrors = libxml_use_internal_errors(true);
			$document->loadHTML('<?xml encoding="utf-8" ?><div id="airport-refresh-root">' . $body . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
			libxml_clear_errors();
			libxml_use_internal_errors($previousErrors);
			$xpath = new DOMXPath($document);
			$root = $document->getElementById('airport-refresh-root');

			if (!$root) {
				$normalizedBlocks[] = $block;
				continue;
			}

			foreach ($xpath->query('.//h1|.//h2|.//h3|.//h4|.//h5|.//h6', $root) as $heading) {
				// $$$$$ Record headings inherit refreshed typography and normal alignment instead of legacy inline widths/justification.
				foreach (['style', 'class', 'id', 'align', 'width', 'face', 'size'] as $presentationAttribute) {
					$heading->removeAttribute($presentationAttribute);
				}
				// $$$$$ CKEditor commonly stores font choices on nested spans/font tags; clear only their presentation attributes so heading text keeps natural spacing.
				foreach ($xpath->query('.//*', $heading) as $headingChild) {
					if (!$headingChild instanceof DOMElement) {
						continue;
					}
					foreach (['style', 'class', 'id', 'align', 'width', 'face', 'size', 'color'] as $presentationAttribute) {
						$headingChild->removeAttribute($presentationAttribute);
					}
				}
			}

			foreach ($xpath->query('.//table', $root) as $table) {
				// $$$$$ Remove legacy visual attributes so every refreshed detail table inherits the shared light table treatment.
				$tableElements = [$table];
				foreach ($xpath->query('.//*', $table) as $tableElement) {
					$tableElements[] = $tableElement;
				}
				foreach ($tableElements as $tableElement) {
					if (!$tableElement instanceof DOMElement) {
						continue;
					}
					foreach (['style', 'class', 'id', 'bgcolor', 'color', 'width', 'height', 'align', 'valign', 'border', 'cellpadding', 'cellspacing', 'nowrap'] as $presentationAttribute) {
						$tableElement->removeAttribute($presentationAttribute);
					}
				}
				$table->setAttribute('class', 'gl-airport-price-table');
				// $$$$$ A separate scroll wrapper preserves native table-column sizing while keeping wide record tables responsive.
				if ($table->parentNode) {
					$tableWrapper = $document->createElement('div');
					$tableWrapper->setAttribute('class', 'gl-airport-table-scroll');
					$table->parentNode->insertBefore($tableWrapper, $table);
					$tableWrapper->appendChild($table);
				}
			}

			// $$$$$ Preserve every record-authored heading, paragraph, list, link and table in its original content block.
			$cleanBody = '';
			foreach ($root->childNodes as $child) {
				$cleanBody .= $document->saveHTML($child);
			}
			$block['body'] = trim($cleanBody);
			$normalizedBlocks[] = $block;
		}

		return [
			'blocks' => $normalizedBlocks,
			// $$$$$ Record tables and destination links remain inline instead of being removed and reconstructed.
			'priceTables' => [],
			'exploreLinks' => [],
		];
	}

	private function getAirportRefreshData(int $airportId): array
	{
		$content = $this->getAirportRefreshContentDefinition();
		// $$$$$ Country data supports localized airport service structured data in the refresh-only SEO payload.
		$airport = $this->cdb->getone("SELECT
				a.country_id,
				c.name AS country_name,
				a.image,
				a.text1_file,
				a.text2_file,
				a.text3_file,
				a.text4_file,
				a.text1_file_alt,
				a.text2_file_alt,
				a.text3_file_alt,
				a.text4_file_alt,
				a.id,
				a.title__ AS airport_title,
				a.text_title__ AS title,
				a.text__ AS text,
				a.text1_title__ AS title1,
				a.text1__ AS text1,
				a.text2_title__ AS title2,
				a.text2__ AS text2,
				a.text3_title__ AS title3,
				a.text3__ AS text3,
				a.text4__ AS text4,
				a.page_title__ AS page_title,
				a.meta_d__ AS meta_d,
				a.meta_k__ AS meta_k,
				b.text__ AS banner_text
			FROM ws_airports AS a
			LEFT JOIN country AS c ON a.country_id=c.id
			LEFT JOIN banner_text AS b ON (a.id=b.page_id AND b.page_type='airport' AND b.active='1')
			WHERE a.id=" . (int) $airportId . " AND a.active='1'
			LIMIT 1");

		if (empty($airport)) {
			return [];
		}

		$airportTitle = trim((string) (($airport['airport_title'] ?? '') ?: ($airport['title'] ?? '')));
		$airport['content_title'] = (string) ($airport['title'] ?? ''); // $$$$$ Preserve text_title_* as the first content-section heading before title is normalized for hero and SEO use.
		$heroFile = $airport['image'] ?: ($airport['text1_file'] ?: ($airport['text2_file'] ?: ($airport['text3_file'] ?: $airport['text4_file'])));
		$airport['title'] = $airportTitle;
		$airport['hero_image'] = $heroFile ? $GLOBALS['uploadairporturl'] . $heroFile : $GLOBALS['weburl'] . 'references/assets/img/zrh-hero.svg';
		$airport['hero_alt'] = $airportTitle;

		$blocks = [];
		$blockDefinitions = [
			['title' => 'content_title', 'body' => 'text', 'image' => 'text1_file', 'alt' => 'text1_file_alt'], // $$$$$ The first paragraph uses its dedicated localized dashboard heading rather than repeating the airport name.
			['title' => 'title1', 'body' => 'text1', 'image' => 'text2_file', 'alt' => 'text2_file_alt'],
			['title' => 'title2', 'body' => 'text2', 'image' => 'text3_file', 'alt' => 'text3_file_alt'],
			['title' => 'title3', 'body' => 'text3', 'image' => 'text4_file', 'alt' => 'text4_file_alt'],
			['title' => '', 'body' => 'text4', 'image' => '', 'alt' => ''],
		];
		foreach ($blockDefinitions as $definition) {
			$body = trim((string) ($airport[$definition['body']] ?? ''));
			$imageFile = $definition['image'] !== '' ? (string) ($airport[$definition['image']] ?? '') : '';
			// $$$$$ The live partial displays text4_file even when text3 is empty; retain that record-level behavior in the refresh.
			$preserveFourthImage = $definition['body'] === 'text3' && $imageFile !== '';
			if ($body === '' && !$preserveFourthImage) {
				continue;
			}
			$blocks[] = [
				'title' => $definition['title'] !== '' ? (string) ($airport[$definition['title']] ?? '') : '',
				'body' => $body,
				'image' => $imageFile !== '' ? $GLOBALS['uploadairporturl'] . $imageFile : '',
				'alt' => (string) (($definition['alt'] !== '' ? ($airport[$definition['alt']] ?? '') : '') ?: $airportTitle),
			];
		}
		$legacyContent = $this->normalizeRefreshLegacyContent($blocks);

		$cars = $this->cdb->getall("SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage, a.title__ AS title, a.text__ AS text, a.id, b.title__ AS title_category, c.title__ AS title_class FROM ws_cars a LEFT JOIN ws_lists_elements b ON a.category_id=b.id LEFT JOIN ws_lists_elements c ON a.class_id=c.id WHERE a.active=1 ORDER BY a.sort DESC");
		$faqs = $this->cdb->getall("SELECT id, title__ AS title, text__ AS text FROM ws_faq WHERE active='1' AND faq_title='" . (int) $airport['id'] . "' AND page_type='airport' ORDER BY sort DESC, id ASC");

		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$relatedAirports = $this->cdb->getall("SELECT a.id, a.title__ AS title, cpu.cpu AS airport_cpu FROM ws_airports AS a LEFT JOIN ws_cpu AS cpu ON cpu.page_id=" . (int) ($GLOBALS['writelink']['airport'] ?? 24) . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' WHERE a.country_id=" . (int) $airport['country_id'] . " AND a.active='1' AND a.id!=" . (int) $airport['id'] . " ORDER BY a.id ASC LIMIT 12");
		foreach ($relatedAirports as &$relatedAirport) {
			$relatedAirport['url'] = $this->buildAirportRefreshUrl((string) ($relatedAirport['airport_cpu'] ?? '')); // $$$$$ Related airport cards stay inside the named refresh route.
		}
		unset($relatedAirport);
		$relatedAirports = array_values(array_filter($relatedAirports, static function (array $relatedAirport): bool {
			return !empty($relatedAirport['url']);
		}));

		return [
			'airportContent' => $content,
			'airportSeo' => $this->getAirportRefreshSeoData($airport, $faqs, $content), // $$$$$ Keep refresh SEO isolated from the live airport template payload.
			'airportRefresh' => [
				'airport' => $airport,
				'blocks' => $legacyContent['blocks'],
				'cars' => $cars,
				'faqs' => $faqs,
				'relatedAirports' => $relatedAirports,
				'reviews' => $content['reviews'] ?? [],
				'priceTables' => $legacyContent['priceTables'],
				'exploreLinks' => $legacyContent['exploreLinks'],
			],
		];
	}

	private function getAirportRefreshSeoData(array $airport, array $faqs, array $content): array
	{
		// $$$$$ Reuse localized airport metadata and production ws_cpu URLs for refresh canonical, hreflang, social, and schema output.
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/';
		$absoluteUrl = static function ($url) use ($baseUrl): string {
			$url = trim((string) $url);
			if ($url === '') {
				return $baseUrl;
			}
			if (preg_match('~^https?://~i', $url)) {
				return $url;
			}

			return rtrim($baseUrl, '/') . '/' . ltrim($url, '/');
		};
		$plainText = static function ($value): string {
			$text = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
			return trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
		};
		$airportPageId = (int) ($GLOBALS['writelink']['airport'] ?? 24);
		$productionPaths = $this->glob['CCpu']->getURLs($airportPageId, (int) ($airport['id'] ?? 0));
		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$fallbackProductionPath = $productionPaths[$mainLanguage] ?? (reset($productionPaths) ?: '/');
		$canonicalPath = $productionPaths[$this->lang] ?? $fallbackProductionPath;
		$canonicalUrl = $absoluteUrl($canonicalPath);
		$alternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (!empty($productionPaths[$languageCode])) {
				$alternates[$languageCode] = $absoluteUrl($productionPaths[$languageCode]);
			}
		}

		$xDefaultUrl = $alternates[$mainLanguage] ?? $canonicalUrl;
		$airportTitle = $plainText($airport['title'] ?? '');
		$serviceType = $plainText($content['terms']['hero_badge']['value'] ?? 'Private airport transfer');
		$serviceName = trim($airportTitle . ' ' . $serviceType);
		$pageTitle = $plainText($airport['page_title'] ?? '');
		if ($pageTitle === '') {
			$pageTitle = trim($serviceName . ' | Grandlane Transfer');
		}
		// $$$$$ Match the live airport metadata contract: use the complete localized DB description without body-copy substitution.
		$description = $plainText($airport['meta_d'] ?? '');
		$keywords = $plainText($airport['meta_k'] ?? ''); // $$$$$ Preserve the localized ws_airports meta_k value on the refresh page.

		$ogLocales = [
			'en' => 'en_US',
			'de' => 'de_DE',
			'fr' => 'fr_FR',
			'it' => 'it_IT',
			'es' => 'es_ES',
			'ru' => 'ru_RU',
		];
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$homeUrl = $absoluteUrl($this->glob['defaultLinks']['home'] ?? '/');
		$destinationsUrl = $absoluteUrl($this->glob['defaultLinks']['destinations'] ?? '/destinations/');

		return [
			'title' => $pageTitle,
			'description' => $description,
			'keywords' => $keywords,
			'robots' => $this->refreshRobotsDirective(), // $$$$$ Production is indexable; preview remains noindex.
			'canonical' => $canonicalUrl,
			'alternates' => $alternates,
			'x_default' => $xDefaultUrl,
			'language' => $currentLanguage,
			'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
			'og_type' => 'website',
			'image' => $absoluteUrl($airport['hero_image'] ?? ($GLOBALS['logoimage'] ?? '')),
			'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
			'home_url' => $homeUrl,
			'destinations_url' => $destinationsUrl,
			'airport_name' => $airportTitle,
			'country_name' => $plainText($airport['country_name'] ?? ''),
			'service_name' => $serviceName,
			'service_type' => $serviceType,
			'destinations_label' => $plainText($GLOBALS['ar_define_langterms']['MSG_ALL_DESTINATIONS'] ?? 'Destinations'),
			'faqs' => $faqs,
		];
	}

	private function getServiceRefreshContentDefinition(): array
	{
		// $$$$$ Staged services use the same shared dictionary resolver as the other refresh page groups.
		$configPath = dirname(__DIR__) . '/config/services-refresh-content.php';
		if (!is_file($configPath)) {
			return ['terms' => [], 'reviews' => []];
		}

		return $this->resolveRefreshContentDefinition(require $configPath);
	}

	private function resolveServiceRefreshId($identifier): int
	{
		// $$$$$ Resolve only an explicit service ID or a current-language production ws_cpu slug.
		$identifier = trim(rawurldecode((string) $identifier), " \t\n\r\0\x0B/");
		if ($identifier === '' || strpos($identifier, '/') !== false) {
			return 0;
		}
		if (ctype_digit($identifier)) {
			return (int) $identifier;
		}

		$safeIdentifier = mysqli_real_escape_string($this->db, $identifier);
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$cpu = $this->cdb->getone("SELECT elem_id FROM ws_cpu WHERE page_id=" . (int) ($GLOBALS['writelink']['service'] ?? 32) . " AND lang='" . $safeLang . "' AND SUBSTRING_INDEX(TRIM(BOTH '/' FROM cpu), '/', -1)='" . $safeIdentifier . "' LIMIT 1");

		return !empty($cpu['elem_id']) ? (int) $cpu['elem_id'] : 0;
	}

	private function buildServiceRefreshUrl(string $productionPath): string
	{
		// $$$$$ REFRESH PRODUCTION SERVICE URL START
		if ($this->refreshProductionMode) {
			return $this->buildProductionUrl($productionPath);
		}
		// $$$$$ REFRESH PRODUCTION SERVICE URL END

		// $$$$$ Build a named localized staging URL from the production service slug.
		$productionSlug = basename(trim((string) parse_url($productionPath, PHP_URL_PATH), '/'));
		if ($productionSlug === '') {
			return '';
		}

		$languagePrefix = $this->lang !== $this->glob['CCpu']->mainLang ? rawurlencode($this->lang) . '/' : '';
		return rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/' . $languagePrefix . 'services-refresh-test/' . rawurlencode(rawurldecode($productionSlug)) . '/';
	}

	private function getServiceRefreshPreferredUrl(int $serviceId): string
	{
		// $$$$$ Canonicalize IDs, missing slashes, and alternate path shapes to the named staged route.
		$productionPaths = $this->glob['CCpu']->getURLs((int) ($GLOBALS['writelink']['service'] ?? 32), $serviceId);
		$preferredUrl = $this->buildServiceRefreshUrl((string) ($productionPaths[$this->lang] ?? ''));
		if ($preferredUrl === '') {
			return '';
		}
		$queryString = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));

		return $preferredUrl . ($queryString !== '' ? '?' . $queryString : '');
	}

	private function getServiceRefreshSeoData(array $service, array $faqs, array $content, string $heroImage): array
	{
		// $$$$$ Build staged metadata exclusively from localized service columns and production ws_cpu URLs.
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/';
		$absoluteUrl = static function ($url) use ($baseUrl): string {
			$url = trim((string) $url);
			return preg_match('~^https?://~i', $url) ? $url : rtrim($baseUrl, '/') . '/' . ltrim($url, '/');
		};
		$plainText = static function ($value): string {
			$text = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
			return trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
		};
		$servicePageId = (int) ($GLOBALS['writelink']['service'] ?? 32);
		$productionPaths = $this->glob['CCpu']->getURLs($servicePageId, (int) ($service['id'] ?? 0));
		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$fallbackPath = $productionPaths[$mainLanguage] ?? (reset($productionPaths) ?: '/');
		$canonicalUrl = $absoluteUrl($productionPaths[$this->lang] ?? $fallbackPath);
		$alternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (!empty($productionPaths[$languageCode])) {
				$alternates[$languageCode] = $absoluteUrl($productionPaths[$languageCode]);
			}
		}

		$serviceName = $plainText($service['title'] ?? '');
		$pageTitle = $plainText($service['page_title'] ?? '');
		if ($pageTitle === '') {
			$pageTitle = trim($serviceName . ' | Grandlane Transfer');
		}
		// $$$$$ Keep service metadata dashboard-authoritative: full localized meta_d with no body-copy fallback.
		$description = $plainText($service['meta_d'] ?? '');
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'it' => 'it_IT', 'es' => 'es_ES', 'ru' => 'ru_RU'];

		return [
			'title' => $pageTitle,
			'description' => $description,
			'keywords' => $plainText($service['meta_k'] ?? ''),
			'robots' => $this->refreshRobotsDirective(), // $$$$$ Production is indexable; preview remains noindex.
			'canonical' => $canonicalUrl,
			'alternates' => $alternates,
			'x_default' => $alternates[$mainLanguage] ?? $canonicalUrl,
			'language' => $currentLanguage,
			'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
			'og_type' => 'website',
			'image' => $absoluteUrl($heroImage),
			'image_alt' => $plainText(($service['text1_file_alt'] ?? '') ?: $serviceName),
			'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
			'home_url' => $absoluteUrl($this->glob['defaultLinks']['home'] ?? '/'),
			'service_name' => $serviceName,
			'service_type' => $plainText($content['terms']['hero_badge']['value'] ?? 'Private chauffeur service'),
			'faqs' => $faqs,
		];
	}

	private function getServiceRefreshData(int $serviceId): array
	{
		// $$$$$ Assemble the complete staged service payload in the controller so templates remain presentation-only.
		$query = "SELECT
			a.image, a.text1_file, a.text2_file, a.text3_file, a.text4_file,
			a.text1_file_alt, a.text2_file_alt, a.text3_file_alt, a.text4_file_alt, a.id,
			a.text_title_" . $this->lang . " AS title,
			a.text_" . $this->lang . " AS text,
			a.text1_title_" . $this->lang . " AS title1,
			a.text1_" . $this->lang . " AS text1,
			a.text2_title_" . $this->lang . " AS title2,
			a.text2_" . $this->lang . " AS text2,
			a.text3_title_" . $this->lang . " AS title3,
			a.text3_" . $this->lang . " AS text3,
			a.text4_" . $this->lang . " AS text4,
			a.page_title_" . $this->lang . " AS page_title,
			a.meta_d_" . $this->lang . " AS meta_d,
			a.meta_k_" . $this->lang . " AS meta_k,
			b.text_" . $this->lang . " AS banner_text
			FROM ws_services AS a
			LEFT JOIN banner_text AS b ON a.id=b.page_id AND b.page_type='service' AND b.active='1'
			WHERE a.id=" . $serviceId . " AND a.active='1' LIMIT 1";
		$result = mysqli_query($this->db, $query);
		if (!$result || mysqli_num_rows($result) !== 1) {
			return [];
		}
		$service = mysqli_fetch_assoc($result);
		$content = $this->getServiceRefreshContentDefinition();

		// $$$$$ Normalize all legacy service rich-text/image pairs into one repeatable presentation contract.
		$blocks = [];
		$definitions = [
			['title' => 'title', 'body' => 'text', 'image' => 'text1_file', 'alt' => 'text1_file_alt'],
			['title' => 'title1', 'body' => 'text1', 'image' => 'text2_file', 'alt' => 'text2_file_alt'],
			['title' => 'title2', 'body' => 'text2', 'image' => 'text3_file', 'alt' => 'text3_file_alt'],
			['title' => 'title3', 'body' => 'text3', 'image' => 'text4_file', 'alt' => 'text4_file_alt'],
			['title' => '', 'body' => 'text4', 'image' => '', 'alt' => ''],
		];
		foreach ($definitions as $definition) {
			$body = trim((string) ($service[$definition['body']] ?? ''));
			if ($body === '') {
				continue;
			}
			$imageFile = $definition['image'] !== '' ? trim((string) ($service[$definition['image']] ?? '')) : '';
			$blocks[] = [
				'title' => $definition['title'] !== '' ? (string) ($service[$definition['title']] ?? '') : '',
				'body' => $body,
				'image' => $imageFile !== '' ? $GLOBALS['uploadserviceurl'] . $imageFile : '',
				'alt' => (string) (($definition['alt'] !== '' ? ($service[$definition['alt']] ?? '') : '') ?: ($service['title'] ?? '')),
			];
		}
		// $$$$$ Service records receive the same heading/table cleanup as the other refreshed detail pages before presentation.
		$blocks = $this->normalizeRefreshLegacyContent($blocks)['blocks'];
		$cars = $this->cdb->getall("SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage, a.title__ AS title, a.text__ AS text, a.id, b.title__ AS title_category, c.title__ AS title_class FROM ws_cars a LEFT JOIN ws_lists_elements b ON a.category_id=b.id LEFT JOIN ws_lists_elements c ON a.class_id=c.id WHERE a.active=1 ORDER BY a.sort DESC");
		$faqs = $this->cdb->getall("SELECT id, title__ AS title, text__ AS text FROM ws_faq WHERE active='1' AND faq_title=" . $serviceId . " AND page_type='service' ORDER BY sort DESC, id ASC");

		// $$$$$ Resolve configured review text through the active dashboard dictionary before rendering.
		$reviews = [];
		foreach (($content['reviews'] ?? []) as $review) {
			$code = (string) ($review['text_code'] ?? '');
			$value = $code !== '' ? (string) (($GLOBALS['ar_define_langterms'] ?? [])[$code] ?? '') : '';
			$review['text'] = trim($value) !== '' ? $value : (string) ($review['fallback'] ?? '');
			$reviews[] = $review;
		}

		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$topAirports = $this->cdb->getall("SELECT a.image, a.text1_file, a.text2_file, a.text3_file, a.text4_file, a.text1_file_alt, a.text2_file_alt, a.text3_file_alt, a.text4_file_alt, a.id, a.title__ AS title, cpu.cpu AS airport_cpu FROM ws_airports AS a LEFT JOIN ws_cpu AS cpu ON cpu.page_id=" . (int) ($GLOBALS['writelink']['airport'] ?? 24) . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' WHERE a.active='1' AND a.top_airport='1'");
		foreach ($topAirports as &$airport) {
			$airport['url'] = $this->buildAirportRefreshUrl((string) ($airport['airport_cpu'] ?? '')); // $$$$$ Top-airport cards use localized named refresh URLs on staged pages.
		}
		unset($airport);
		$topAirports = array_values(array_filter($topAirports, static function (array $airport): bool {
			return !empty($airport['url']); }));

		$relatedServices = $this->cdb->getall("SELECT a.id, a.title__ AS title, a.text__ AS text, a.text1_file, a.text1_file_alt, cpu.cpu AS service_cpu FROM ws_services AS a LEFT JOIN ws_cpu AS cpu ON cpu.page_id=" . (int) ($GLOBALS['writelink']['service'] ?? 32) . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' WHERE a.active='1' AND a.id!=" . $serviceId . " ORDER BY a.sort DESC, a.id DESC LIMIT 8");
		foreach ($relatedServices as &$relatedService) {
			$relatedService['url'] = $this->buildServiceRefreshUrl((string) ($relatedService['service_cpu'] ?? '')); // $$$$$ Related services bypass numeric redirects with localized staged slugs.
			$relatedService['image_url'] = !empty($relatedService['text1_file']) ? $GLOBALS['uploadserviceurl'] . $relatedService['text1_file'] : '';
		}
		unset($relatedService);
		$relatedServices = array_values(array_filter($relatedServices, static function (array $relatedService): bool {
			return !empty($relatedService['url']); }));

		$heroFile = '';
		foreach (['image', 'text1_file', 'text2_file', 'text3_file', 'text4_file'] as $imageField) {
			if (!empty($service[$imageField])) {
				$heroFile = (string) $service[$imageField];
				break;
			}
		}
		$heroImage = $heroFile !== '' ? $GLOBALS['uploadserviceurl'] . $heroFile : $GLOBALS['weburl'] . 'images/intercity-ride-banner.png';
		$seo = $this->getServiceRefreshSeoData($service, $faqs, $content, $heroImage);

		return [
			'page_data' => $service,
			'serviceContent' => $content,
			'serviceBlocks' => $blocks,
			'serviceCars' => $cars,
			'serviceFaqs' => $faqs,
			'serviceReviews' => $reviews,
			'topairport' => $topAirports,
			'relatedServices' => $relatedServices,
			'serviceHeroImage' => $heroImage,
			'serviceSeo' => $seo,
		];
	}

	// $$$$$ Destinations refresh fixed copy uses the shared dashboard dictionary resolver without changing the live destinations page.
	private function getDestinationsRefreshContentDefinition(): array
	{
		$configPath = dirname(__DIR__) . '/config/destinations-refresh-content.php';
		if (!is_file($configPath)) {
			return ['terms' => []];
		}

		return $this->resolveRefreshContentDefinition(require $configPath);
	}

	// $$$$$ Normalize the staged listing aliases to one localized named URL while preserving its query string.
	private function getDestinationsRefreshPreferredUrl(): string
	{
		$languagePrefix = $this->lang !== $this->glob['CCpu']->mainLang ? rawurlencode($this->lang) . '/' : '';
		$preferredUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/' . $languagePrefix . 'destinations-refresh-test/';
		$queryString = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));

		return $preferredUrl . ($queryString !== '' ? '?' . $queryString : '');
	}

	// $$$$$ Build listing metadata from the localized production ws_pages record and its ws_cpu URLs.
	private function getDestinationsRefreshSeoData(array $page, array $groups, array $content): array
	{
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/';
		$absoluteUrl = static function ($url) use ($baseUrl): string {
			$url = trim((string) $url);
			return preg_match('~^https?://~i', $url) ? $url : rtrim($baseUrl, '/') . '/' . ltrim($url, '/');
		};
		$plainText = static function ($value): string {
			$text = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
			return trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
		};
		$pageId = (int) ($page['id'] ?? 0);
		$productionPaths = $pageId > 0 ? $this->glob['CCpu']->getURLs($pageId, 0) : [];
		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$fallbackPath = $productionPaths[$mainLanguage] ?? (reset($productionPaths) ?: ($this->glob['defaultLinks']['destinations'] ?? '/destinations/'));
		$canonicalUrl = $absoluteUrl($productionPaths[$this->lang] ?? $fallbackPath);
		$alternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (!empty($productionPaths[$languageCode])) {
				$alternates[$languageCode] = $absoluteUrl($productionPaths[$languageCode]);
			}
		}

		$title = $plainText($page['page_title'] ?? '');
		if ($title === '') {
			$title = $plainText($page['title'] ?? 'Destinations') . ' | Grandlane Transfer';
		}
		// $$$$$ Keep destinations metadata dashboard-authoritative: full localized meta_d with no page/design fallback.
		$description = $plainText($page['meta_d'] ?? '');
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'it' => 'it_IT', 'es' => 'es_ES', 'ru' => 'ru_RU'];
		$airportCount = 0;
		foreach ($groups as $group) {
			$airportCount += count($group['airports'] ?? []);
		}

		return [
			'title' => $title,
			'description' => $description,
			'keywords' => $plainText($page['meta_k'] ?? ''),
			'robots' => $this->refreshRobotsDirective(), // $$$$$ Production is indexable; preview remains noindex.
			'canonical' => $canonicalUrl,
			'alternates' => $alternates,
			'x_default' => $alternates[$mainLanguage] ?? $canonicalUrl,
			'language' => $currentLanguage,
			'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
			'og_type' => 'website',
			'image' => $absoluteUrl($GLOBALS['logoimage'] ?? ''),
			'image_alt' => $plainText($page['title'] ?? 'Grandlane destinations'),
			'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
			'home_url' => $absoluteUrl($this->glob['defaultLinks']['home'] ?? '/'),
			'destinations_name' => $plainText($page['title'] ?? 'Destinations'),
			'airport_count' => $airportCount,
		];
	}

	// $$$$$ Assemble the staged directory from row-level database records so IDs, titles, and localized slugs cannot drift out of alignment.
	private function getDestinationsRefreshData(): array
	{
		$content = $this->getDestinationsRefreshContentDefinition();
		$page = $this->cdb->getone("SELECT id, title__ AS title, page_title__ AS page_title, meta_d__ AS meta_d, meta_k__ AS meta_k, text__ AS text FROM ws_pages WHERE name='destinations' LIMIT 1");
		if (empty($page)) {
			return [];
		}

		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$airportPageId = (int) ($GLOBALS['writelink']['airport'] ?? 24);
		$airportRows = $this->cdb->getall("SELECT
			a.id, a.country_id, a.title__ AS title, a.image,
			a.text1_file, a.text2_file, a.text3_file, a.text4_file,
			a.text1_file_alt, a.text2_file_alt, a.text3_file_alt, a.text4_file_alt,
			c.name AS country_name, cpu.cpu AS production_cpu
			FROM ws_airports AS a
			LEFT JOIN country AS c ON c.id=a.country_id
			LEFT JOIN ws_cpu AS cpu ON cpu.page_id=" . $airportPageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "'
			WHERE a.active='1'
			ORDER BY COALESCE(c.name, ''), a.sort DESC, a.id ASC");

		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$grouped = [];
		foreach ($airportRows as $airport) {
			$productionPath = trim((string) ($airport['production_cpu'] ?? ''));
			$refreshUrl = $this->buildAirportRefreshUrl($productionPath);
			if ($productionPath === '' || $refreshUrl === '') {
				continue; // $$$$$ Never create numeric or cross-language fallbacks for airports missing a localized named URL.
			}
			$countryId = (int) ($airport['country_id'] ?? 0);
			$countryName = trim((string) ($airport['country_name'] ?? ''));
			$groupKey = $countryId > 0 ? 'country-' . $countryId : 'country-uncategorized';
			if (!isset($grouped[$groupKey])) {
				$grouped[$groupKey] = [
					'id' => $countryId,
					'name' => $countryName !== '' ? $countryName : (string) ($content['terms']['uncategorized_country']['value'] ?? 'Other destinations'),
					'airports' => [],
				];
			}
			$imageFile = (string) (($airport['image'] ?? '') ?: (($airport['text1_file'] ?? '') ?: (($airport['text2_file'] ?? '') ?: (($airport['text3_file'] ?? '') ?: ($airport['text4_file'] ?? '')))));
			$imageAlt = (string) (($airport['text1_file_alt'] ?? '') ?: (($airport['text2_file_alt'] ?? '') ?: (($airport['text3_file_alt'] ?? '') ?: (($airport['text4_file_alt'] ?? '') ?: ($airport['title'] ?? '')))));
			$airport['url'] = $refreshUrl;
			$airport['production_url'] = $baseUrl . '/' . ltrim($productionPath, '/');
			$airport['image_url'] = $imageFile !== '' ? $GLOBALS['uploadairporturl'] . $imageFile : '';
			$airport['image_alt'] = $imageAlt;
			$grouped[$groupKey]['airports'][] = $airport;
		}

		$cars = $this->cdb->getall("SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage, a.title__ AS title, a.text__ AS text, a.id, b.title__ AS title_category, c.title__ AS title_class FROM ws_cars a LEFT JOIN ws_lists_elements b ON a.category_id=b.id LEFT JOIN ws_lists_elements c ON a.class_id=c.id WHERE a.active=1 ORDER BY a.sort DESC");
		$groups = array_values($grouped);

		return [
			'destinationsPage' => $page,
			'destinationsContent' => $content,
			'destinationGroups' => $groups,
			'destinationsCars' => $cars,
			'destinationsSeo' => $this->getDestinationsRefreshSeoData($page, $groups, $content),
		];
	}

	// $$$$$ Resolve minimal city-listing scaffold copy now; the dedicated config will extend this contract in the content phase.
	private function getCitiesRefreshContentDefinition(): array
	{
		$configPath = dirname(__DIR__) . '/config/cities-refresh-content.php';
		$definition = is_file($configPath) ? require $configPath : [
			'terms' => [
				'hero_badge' => ['code' => 'MSG_CITIES_REFRESH_HERO_BADGE', 'fallback' => 'Cities and chauffeur routes'],
				'hero_title' => ['code' => 'MSG_ALL_OUR_TOP_CITIES', 'fallback' => 'All Cities'],
				'hero_description' => ['code' => 'MSG_CITIES_REFRESH_HERO_DESCRIPTION', 'fallback' => 'Your ground transportation is just a call away.'],
				'scaffold_title' => ['code' => 'MSG_CITIES_REFRESH_SCAFFOLD_TITLE', 'fallback' => 'The refreshed city directory is being prepared.'],
				'not_found_description' => ['code' => 'MSG_CITIES_REFRESH_NOT_FOUND_DESCRIPTION', 'fallback' => 'The requested city directory page is unavailable.'],
				'back_to_cities' => ['code' => 'MSG_CITIES_REFRESH_BACK_TO_CITIES', 'fallback' => 'View all cities'],
			],
		];

		return $this->resolveRefreshContentDefinition($definition);
	}

	// $$$$$ Resolve minimal city-detail scaffold copy independently from the future full detail content config.
	private function getCityRefreshContentDefinition(): array
	{
		$configPath = dirname(__DIR__) . '/config/city-refresh-content.php';
		$definition = is_file($configPath) ? require $configPath : [
			'terms' => [
				'hero_badge' => ['code' => 'MSG_CITY_REFRESH_HERO_BADGE', 'fallback' => 'Private city transfer'],
				'hero_description' => ['code' => 'MSG_CITY_REFRESH_HERO_DESCRIPTION', 'fallback' => 'Private chauffeur travel shaped around your schedule and destination.'],
				'scaffold_title' => ['code' => 'MSG_CITY_REFRESH_SCAFFOLD_TITLE', 'fallback' => 'The refreshed city page is being prepared.'],
				'not_found_description' => ['code' => 'MSG_CITY_REFRESH_NOT_FOUND_DESCRIPTION', 'fallback' => 'The requested city page is unavailable.'],
				'back_to_cities' => ['code' => 'MSG_CITY_REFRESH_BACK_TO_CITIES', 'fallback' => 'View all cities'],
			],
		];

		$definition = $this->resolveRefreshContentDefinition($definition);
		// $$$$$ Resolve review body copy through the active dashboard dictionary while retaining configured fallbacks.
		$dictionary = $GLOBALS['ar_define_langterms'] ?? [];
		foreach (($definition['reviews'] ?? []) as $key => $review) {
			$code = (string) ($review['text_code'] ?? '');
			$value = $code !== '' ? (string) ($dictionary[$code] ?? '') : '';
			$definition['reviews'][$key]['text'] = trim($value) !== '' ? $value : (string) ($review['fallback'] ?? '');
		}

		return $definition;
	}

	// $$$$$ Resolve intercity-detail fixed copy and reviews through the same active-language dashboard dictionary as the other refresh detail groups.
	private function getIntercityRefreshContentDefinition(): array
	{
		$configPath = dirname(__DIR__) . '/config/intercity-refresh-content.php';
		$definition = is_file($configPath) ? require $configPath : ['terms' => []];
		$definition = $this->resolveRefreshContentDefinition($definition);
		foreach (($definition['reviews'] ?? []) as $key => $review) {
			$code = (string) ($review['text_code'] ?? '');
			$value = $code !== '' ? (string) (($GLOBALS['ar_define_langterms'] ?? [])[$code] ?? '') : '';
			$definition['reviews'][$key]['text'] = trim($value) !== '' ? $value : (string) ($review['fallback'] ?? '');
		}

		return $definition;
	}

	// $$$$$ Normalize listing aliases to one language-aware named staging URL while retaining the original query string.
	private function getCitiesRefreshPreferredUrl(): string
	{
		$languagePrefix = $this->lang !== $this->glob['CCpu']->mainLang ? rawurlencode($this->lang) . '/' : '';
		$preferredUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/' . $languagePrefix . 'cities-refresh-test/';
		$queryString = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));

		return $preferredUrl . ($queryString !== '' ? '?' . $queryString : '');
	}

	// $$$$$ Turn a stored image filename into an existing public upload URL without guessing a non-existent asset.
	private function resolveRefreshStoredImage(string $file, array $directories, string $fallback = ''): string
	{
		$file = trim($file);
		if ($file === '') {
			return $fallback;
		}
		if (preg_match('~^https?://~i', $file)) {
			return $file;
		}
		$safeFile = basename($file);
		foreach ($directories as $directory) {
			$relativeDirectory = trim((string) $directory, '/');
			$absolutePath = dirname(__DIR__) . '/' . $relativeDirectory . '/' . $safeFile;
			if (is_file($absolutePath)) {
				return rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/' . $relativeDirectory . '/' . rawurlencode($safeFile);
			}
		}

		return $fallback;
	}

	// $$$$$ Build production-only listing metadata, hreflang URLs, and schema inputs from the localized ws_pages record.
	private function getCitiesRefreshSeoData(array $page, array $cities, array $intercities, array $services): array
	{
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$pageId = (int) ($page['id'] ?? 0);
		$productionPaths = $pageId > 0 ? $this->glob['CCpu']->getURLs($pageId, 0) : [];
		// $$$$$ The named test route must remain usable when an older database has no name='morecity' page row; the normal URL map is the authoritative current-language fallback.
		$currentProductionPath = (string) ($productionPaths[$this->lang] ?? ($this->glob['defaultLinks']['morecity'] ?? ''));
		if ($currentProductionPath === '') {
			$currentProductionPath = $this->lang === $this->glob['CCpu']->mainLang ? '/cities/' : '/' . rawurlencode($this->lang) . '/cities/';
		}
		$productionPaths[$this->lang] = $currentProductionPath;
		$alternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (!empty($productionPaths[$languageCode])) {
				$alternates[$languageCode] = $baseUrl . '/' . ltrim((string) $productionPaths[$languageCode], '/');
			}
		}
		$plainText = static function ($value): string {
			return trim((string) preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
		};
		$description = $plainText($page['meta_d'] ?? '');
		if ($description === '') {
			$description = $plainText($page['text'] ?? '');
			if (function_exists('mb_strlen') && mb_strlen($description, 'UTF-8') > 160) {
				$description = rtrim(mb_substr($description, 0, 157, 'UTF-8')) . '...';
			} elseif (strlen($description) > 160) {
				$description = rtrim(substr($description, 0, 157)) . '...';
			}
		}
		$imageFile = '';
		foreach (['text1_file', 'text2_file', 'text3_file', 'text4_file'] as $field) {
			if (!empty($page[$field])) {
				$imageFile = (string) $page[$field];
				break;
			}
		}
		$fallbackImage = (string) (($cities[0]['image_url'] ?? '') ?: ($GLOBALS['logoimage'] ?? ''));
		$image = $this->resolveRefreshStoredImage($imageFile, ['upload/cities', 'upload/userfiles/images', 'upload/userfiles'], $fallbackImage); // $$$$$ Prefer a database-backed city image when the ws_pages image field is empty.
		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'it' => 'it_IT', 'es' => 'es_ES', 'ru' => 'ru_RU'];
		$pageName = $plainText(($page['title'] ?? '') ?: 'Cities');

		return [
			'title' => $plainText($page['page_title'] ?? '') ?: $pageName . ' | Grandlane Transfer',
			'description' => $description,
			'keywords' => $plainText($page['meta_k'] ?? ''),
			'robots' => $this->refreshRobotsDirective(), // $$$$$ Production is indexable; preview remains noindex.
			'canonical' => $baseUrl . '/' . ltrim($currentProductionPath, '/'),
			'alternates' => $alternates,
			'x_default' => (string) ($alternates[$mainLanguage] ?? ''),
			'language' => $currentLanguage,
			'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
			'og_type' => 'website',
			'image' => $image,
			'image_alt' => $pageName,
			'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
			'home_url' => $baseUrl . '/' . ltrim((string) ($this->glob['defaultLinks']['home'] ?? '/'), '/'),
			'page_name' => $pageName,
			'cities_count' => count($cities),
			'intercities_count' => count($intercities),
			'services_count' => count($services),
		];
	}

	// $$$$$ Assemble all three localized listing sources in the controller and keep production/staged URL roles explicit.
	private function getCitiesRefreshData(): array
	{
		$content = $this->getCitiesRefreshContentDefinition();
		// $$$$$ Resolve the production listing page by its configured name first and by its actual localized URL for older installations whose name field differs.
		$page = $this->cdb->getone("SELECT id, title__ AS title, page_title__ AS page_title, meta_d__ AS meta_d, meta_k__ AS meta_k, text__ AS text FROM ws_pages WHERE name='morecity' LIMIT 1");
		if (empty($page)) {
			$safeLang = mysqli_real_escape_string($this->db, $this->lang);
			$safeListingPath = mysqli_real_escape_string($this->db, (string) ($this->glob['defaultLinks']['morecity'] ?? ''));
			if ($safeListingPath !== '') {
				$page = $this->cdb->getone("SELECT p.id, p.title__ AS title, p.page_title__ AS page_title, p.meta_d__ AS meta_d, p.meta_k__ AS meta_k, p.text__ AS text FROM ws_pages AS p INNER JOIN ws_cpu AS cpu ON cpu.page_id=p.id AND cpu.elem_id=0 WHERE cpu.lang='" . $safeLang . "' AND cpu.cpu='" . $safeListingPath . "' LIMIT 1");
			}
		}
		if (empty($page)) {
			$page = [
				'id' => 0,
				'title' => (string) ($content['terms']['hero_title']['value'] ?? 'All Cities'),
				'page_title' => (string) ($content['terms']['hero_title']['value'] ?? 'All Cities'),
				'meta_d' => (string) ($content['terms']['hero_description']['value'] ?? ''),
				'meta_k' => '',
				'text' => (string) ($content['terms']['hero_description']['value'] ?? ''),
			]; // $$$$$ Missing optional page metadata no longer hides an otherwise valid directory.
		}

		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$cityPageId = (int) ($GLOBALS['writelink']['city'] ?? 23);
		$intercityPageId = (int) ($GLOBALS['writelink']['intercity'] ?? 39);
		$servicePageId = (int) ($GLOBALS['writelink']['service'] ?? 32);
		$cities = $this->cdb->getall("SELECT a.id, a.title__ AS title, a.preview__ AS preview, a.text__ AS text, a.image, a.text1_file, a.text1_file_alt, a.text2_file, a.text2_file_alt, a.text3_file, a.text3_file_alt, a.text4_file, a.text4_file_alt, cpu.cpu AS production_cpu FROM ws_footer_cities AS a INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . $cityPageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active='1' ORDER BY a.sort DESC, a.id DESC");
		foreach ($cities as &$city) {
			$productionPath = (string) ($city['production_cpu'] ?? '');
			$city['url'] = $this->buildCityRefreshUrl($productionPath, $this->lang);
			$city['production_url'] = $baseUrl . '/' . ltrim($productionPath, '/');
			$imageFile = (string) (($city['image'] ?? '') ?: (($city['text1_file'] ?? '') ?: (($city['text2_file'] ?? '') ?: (($city['text3_file'] ?? '') ?: ($city['text4_file'] ?? '')))));
			$city['image_url'] = $imageFile !== '' ? $GLOBALS['uploadcityurl'] . $imageFile : '';
			$city['image_alt'] = (string) (($city['text1_file_alt'] ?? '') ?: (($city['text2_file_alt'] ?? '') ?: (($city['text3_file_alt'] ?? '') ?: (($city['text4_file_alt'] ?? '') ?: ($city['title'] ?? '')))));
		}
		unset($city);
		$cities = array_values(array_filter($cities, static function (array $record): bool {
			return !empty($record['url']) && !empty($record['production_url']); }));

		$intercities = $this->cdb->getall("SELECT a.id, a.title__ AS title, a.preview__ AS preview, a.text__ AS text, a.image, a.text1_file, a.text1_file_alt, cpu.cpu AS production_cpu FROM ws_inridecities AS a INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . $intercityPageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active='1' ORDER BY a.sort DESC, a.id DESC");
		foreach ($intercities as &$intercity) {
			$productionPath = (string) ($intercity['production_cpu'] ?? '');
			$intercity['url'] = $this->buildIntercityRefreshUrl($productionPath, $this->lang); // $$$$$ Refreshed city-directory cards now enter the isolated named intercity detail route.
			$intercity['production_url'] = $baseUrl . '/' . ltrim($productionPath, '/'); // $$$$$ Canonical and listing schema continue to reference the production page-ID-39 URL.
			$imageFile = (string) (($intercity['image'] ?? '') ?: ($intercity['text1_file'] ?? ''));
			$intercity['image_url'] = $imageFile !== '' ? $GLOBALS['uploadintercityurl'] . $imageFile : '';
			$intercity['image_alt'] = (string) (($intercity['text1_file_alt'] ?? '') ?: ($intercity['title'] ?? ''));
		}
		unset($intercity);
		$intercities = array_values(array_filter($intercities, static function (array $record): bool {
			return !empty($record['url']) && !empty($record['production_url']); })); // $$$$$ Omit route cards that lack a localized named URL instead of exposing numeric fallbacks.

		$services = $this->cdb->getall("SELECT a.id, a.title__ AS title, a.preview__ AS preview, a.text__ AS text, a.image, a.text1_file, a.text1_file_alt, cpu.cpu AS production_cpu FROM ws_services AS a INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . $servicePageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active='1' ORDER BY a.sort DESC, a.id DESC");
		foreach ($services as &$service) {
			$productionPath = (string) ($service['production_cpu'] ?? '');
			$service['url'] = $this->buildServiceRefreshUrl($productionPath);
			$service['production_url'] = $baseUrl . '/' . ltrim($productionPath, '/');
			$imageFile = (string) (($service['image'] ?? '') ?: ($service['text1_file'] ?? ''));
			$service['image_url'] = $imageFile !== '' ? $GLOBALS['uploadserviceurl'] . $imageFile : '';
			$service['image_alt'] = (string) (($service['text1_file_alt'] ?? '') ?: ($service['title'] ?? ''));
		}
		unset($service);
		$services = array_values(array_filter($services, static function (array $record): bool {
			return !empty($record['url']) && !empty($record['production_url']); }));
		$seo = $this->getCitiesRefreshSeoData($page, $cities, $intercities, $services);

		return [
			'citiesPage' => $page,
			'citiesContent' => $content,
			'cities' => $cities,
			'intercities' => $intercities,
			'cityServices' => $services,
			'citiesSeo' => $seo,
		];
	}

	// $$$$$ Resolve a staged city only from an explicit ID or the current-language page-ID-23 production slug.
	private function resolveCityRefreshId($identifier): int
	{
		$identifier = trim(rawurldecode((string) $identifier), " \t\n\r\0\x0B/");
		if ($identifier === '' || strpos($identifier, '/') !== false) {
			return 0;
		}
		if (ctype_digit($identifier)) {
			return (int) $identifier;
		}

		$safeIdentifier = mysqli_real_escape_string($this->db, $identifier);
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$cityPageId = (int) ($GLOBALS['writelink']['city'] ?? 23);
		$cpu = $this->cdb->getone("SELECT elem_id FROM ws_cpu WHERE page_id=" . $cityPageId . " AND lang='" . $safeLang . "' AND SUBSTRING_INDEX(TRIM(BOTH '/' FROM cpu), '/', -1)='" . $safeIdentifier . "' LIMIT 1");

		return !empty($cpu['elem_id']) ? (int) $cpu['elem_id'] : 0;
	}

	// $$$$$ Convert a localized production city path into its isolated named staging equivalent without exposing an ID.
	private function buildCityRefreshUrl(string $productionPath, string $language = ''): string
	{
		// $$$$$ REFRESH PRODUCTION CITY URL START
		if ($this->refreshProductionMode) {
			return $this->buildProductionUrl($productionPath);
		}
		// $$$$$ REFRESH PRODUCTION CITY URL END

		$productionSlug = basename(trim((string) parse_url($productionPath, PHP_URL_PATH), '/'));
		if ($productionSlug === '') {
			return '';
		}

		$routeLanguage = $language !== '' ? $language : $this->lang;
		$languagePrefix = $routeLanguage !== $this->glob['CCpu']->mainLang ? rawurlencode($routeLanguage) . '/' : '';

		return rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/' . $languagePrefix . 'city-refresh-test/' . rawurlencode(rawurldecode($productionSlug)) . '/';
	}

	// $$$$$ Normalize numeric IDs, .php aliases, language prefixes, and missing slashes to a localized named city test URL.
	private function getCityRefreshPreferredUrl(int $cityId): string
	{
		$productionPaths = $this->glob['CCpu']->getURLs((int) ($GLOBALS['writelink']['city'] ?? 23), $cityId);
		$preferredUrl = $this->buildCityRefreshUrl((string) ($productionPaths[$this->lang] ?? ''), $this->lang);
		if ($preferredUrl === '') {
			return '';
		}
		$queryString = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));

		return $preferredUrl . ($queryString !== '' ? '?' . $queryString : '');
	}

	// $$$$$ Assemble localized city content, repeatable blocks, FAQs, fleet, reviews, and related named routes in the controller.
	private function getCityRefreshScaffoldData(int $cityId): array
	{
		$city = $this->cdb->getone("SELECT a.id, a.title__ AS city_name, a.text_title__ AS title, a.text__ AS text, a.text1_title__ AS title1, a.text1__ AS text1, a.text2_title__ AS title2, a.text2__ AS text2, a.text3_title__ AS title3, a.text3__ AS text3, a.text4__ AS text4, a.page_title__ AS page_title, a.meta_d__ AS meta_d, a.meta_k__ AS meta_k, a.image, a.text1_file, a.text1_file_alt, a.text2_file, a.text2_file_alt, a.text3_file, a.text3_file_alt, a.text4_file, a.text4_file_alt, b.text__ AS banner_text FROM ws_footer_cities AS a LEFT JOIN banner_text AS b ON a.id=b.page_id AND b.page_type='city' AND b.active='1' WHERE a.id=" . $cityId . " AND a.active='1' LIMIT 1");
		if (empty($city)) {
			return [];
		}

		$productionPaths = $this->glob['CCpu']->getURLs((int) ($GLOBALS['writelink']['city'] ?? 23), $cityId);
		if (empty($productionPaths[$this->lang])) {
			return [];
		}
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$absoluteProductionUrls = [];
		$stagedAlternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (empty($productionPaths[$languageCode])) {
				continue;
			}
			$absoluteProductionUrls[$languageCode] = $baseUrl . '/' . ltrim((string) $productionPaths[$languageCode], '/');
			$stagedAlternates[$languageCode] = $this->buildCityRefreshUrl((string) $productionPaths[$languageCode], (string) $languageCode);
		}

		$cityTitle = trim((string) (($city['city_name'] ?? '') ?: (($city['title'] ?? '') ?: ($city['page_title'] ?? ''))));
		$heroFile = '';
		$heroAlt = $cityTitle;
		foreach ([['image', ''], ['text1_file', 'text1_file_alt'], ['text2_file', 'text2_file_alt'], ['text3_file', 'text3_file_alt'], ['text4_file', 'text4_file_alt']] as $imageDefinition) {
			if (!empty($city[$imageDefinition[0]])) {
				$heroFile = (string) $city[$imageDefinition[0]];
				$heroAlt = (string) (($imageDefinition[1] !== '' ? ($city[$imageDefinition[1]] ?? '') : '') ?: $cityTitle);
				break;
			}
		}
		$city['city_name'] = $cityTitle;
		$city['hero_image'] = $heroFile !== '' ? $GLOBALS['uploadcityurl'] . $heroFile : $GLOBALS['weburl'] . 'images/airport-banner.png';
		$city['hero_alt'] = $heroAlt;

		// $$$$$ Normalize every legacy city rich-text/image pairing into a repeatable presentation structure.
		$blocks = [];
		$definitions = [
			['title' => 'title', 'body' => 'text', 'image' => 'text1_file', 'alt' => 'text1_file_alt'],
			['title' => 'title1', 'body' => 'text1', 'image' => 'text2_file', 'alt' => 'text2_file_alt'],
			['title' => 'title2', 'body' => 'text2', 'image' => 'text3_file', 'alt' => 'text3_file_alt'],
			['title' => 'title3', 'body' => 'text3', 'image' => 'text4_file', 'alt' => 'text4_file_alt'],
			['title' => '', 'body' => 'text4', 'image' => '', 'alt' => ''],
		];
		foreach ($definitions as $definition) {
			$body = trim((string) ($city[$definition['body']] ?? ''));
			if ($body === '') {
				continue;
			}
			$imageFile = $definition['image'] !== '' ? trim((string) ($city[$definition['image']] ?? '')) : '';
			$blocks[] = [
				'title' => $definition['title'] !== '' ? (string) ($city[$definition['title']] ?? '') : '',
				'body' => $body,
				'image' => $imageFile !== '' ? $GLOBALS['uploadcityurl'] . $imageFile : '',
				'alt' => (string) (($definition['alt'] !== '' ? ($city[$definition['alt']] ?? '') : '') ?: $cityTitle),
			];
		}
		// $$$$$ City detail records use the same preserved-content heading and responsive-table normalization as airport records.
		$blocks = $this->normalizeRefreshLegacyContent($blocks)['blocks'];

		$cars = $this->cdb->getall("SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage, a.title__ AS title, a.text__ AS text, a.id, b.title__ AS title_category, c.title__ AS title_class FROM ws_cars a LEFT JOIN ws_lists_elements b ON a.category_id=b.id LEFT JOIN ws_lists_elements c ON a.class_id=c.id WHERE a.active=1 ORDER BY a.sort DESC");
		$faqs = $this->cdb->getall("SELECT id, title__ AS title, text__ AS text FROM ws_faq WHERE active='1' AND faq_title=" . $cityId . " AND page_type='city' ORDER BY sort DESC, id ASC");
		$faqs = array_values(array_filter($faqs, static function (array $faq): bool {
			return trim(strip_tags((string) ($faq['title'] ?? ''))) !== '' && trim(strip_tags((string) ($faq['text'] ?? ''))) !== ''; })); // $$$$$ Visible FAQ rows and FAQPage schema share the same non-empty localized record set.
		$content = $this->getCityRefreshContentDefinition();
		$reviews = array_values($content['reviews'] ?? []);
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$relatedCities = $this->cdb->getall("SELECT a.id, a.title__ AS title, a.preview__ AS preview, a.text1_file, a.text1_file_alt, cpu.cpu AS production_cpu FROM ws_footer_cities AS a INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . (int) ($GLOBALS['writelink']['city'] ?? 23) . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active='1' AND a.id!=" . $cityId . " ORDER BY a.top_city DESC, a.sort DESC, a.id DESC LIMIT 8");
		foreach ($relatedCities as &$relatedCity) {
			$relatedCity['url'] = $this->buildCityRefreshUrl((string) ($relatedCity['production_cpu'] ?? ''), $this->lang);
			$relatedCity['production_url'] = $baseUrl . '/' . ltrim((string) ($relatedCity['production_cpu'] ?? ''), '/');
			$relatedCity['image_url'] = !empty($relatedCity['text1_file']) ? $GLOBALS['uploadcityurl'] . $relatedCity['text1_file'] : '';
			$relatedCity['image_alt'] = (string) (($relatedCity['text1_file_alt'] ?? '') ?: ($relatedCity['title'] ?? ''));
		}
		unset($relatedCity);
		$relatedCities = array_values(array_filter($relatedCities, static function (array $record): bool {
			return !empty($record['url']); }));

		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$canonical = (string) ($absoluteProductionUrls[$this->lang] ?? '');
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'it' => 'it_IT', 'es' => 'es_ES', 'ru' => 'ru_RU'];
		$description = trim((string) ($city['meta_d'] ?? ''));
		if ($description === '') {
			$description = trim((string) preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) ($city['text'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
		}

		return [
			'cityRefresh' => $city,
			'cityContent' => $content,
			'cityBlocks' => $blocks,
			'cityCars' => $cars,
			'cityFaqs' => $faqs,
			'cityReviews' => $reviews,
			'relatedCities' => $relatedCities,
			'citySeo' => [
				'title' => trim((string) ($city['page_title'] ?? '')) ?: $cityTitle,
				'description' => $description,
				'keywords' => trim((string) ($city['meta_k'] ?? '')),
				'robots' => $this->refreshRobotsDirective(), // $$$$$ Production is indexable; preview remains noindex.
				'canonical' => $canonical,
				'alternates' => $absoluteProductionUrls,
				'staged_alternates' => $stagedAlternates,
				'x_default' => (string) ($absoluteProductionUrls[$mainLanguage] ?? $canonical),
				'image' => $city['hero_image'],
				'image_alt' => $heroAlt,
				'language' => $currentLanguage,
				'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
				'og_type' => 'website',
				'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
				'home_url' => $baseUrl . '/' . ltrim((string) ($this->glob['defaultLinks']['home'] ?? '/'), '/'),
				'cities_url' => $baseUrl . '/' . ltrim((string) ($this->glob['defaultLinks']['morecity'] ?? '/cities/'), '/'),
				'city_name' => $cityTitle,
				'service_type' => (string) ($content['terms']['hero_badge']['value'] ?? 'Private city transfer'),
				'faqs' => $faqs,
			],
		];
	}

	// $$$$$ Resolve an intercity staging identifier only from a numeric alias or the current-language page-ID-39 production slug.
	private function resolveIntercityRefreshId($identifier): int
	{
		$identifier = trim(rawurldecode((string) $identifier), " \t\n\r\0\x0B/");
		if ($identifier === '' || strpos($identifier, '/') !== false) {
			return 0;
		}
		if (ctype_digit($identifier)) {
			return (int) $identifier;
		}

		$safeIdentifier = mysqli_real_escape_string($this->db, $identifier);
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$intercityPageId = (int) ($GLOBALS['writelink']['intercity'] ?? 39);
		$cpu = $this->cdb->getone("SELECT elem_id FROM ws_cpu WHERE page_id=" . $intercityPageId . " AND lang='" . $safeLang . "' AND SUBSTRING_INDEX(TRIM(BOTH '/' FROM cpu), '/', -1)='" . $safeIdentifier . "' LIMIT 1");

		return !empty($cpu['elem_id']) ? (int) $cpu['elem_id'] : 0;
	}

	// $$$$$ Convert a localized production intercity path into the isolated named staging namespace without exposing database IDs.
	private function buildIntercityRefreshUrl(string $productionPath, string $language = ''): string
	{
		// $$$$$ REFRESH PRODUCTION INTERCITY URL START
		if ($this->refreshProductionMode) {
			return $this->buildProductionUrl($productionPath);
		}
		// $$$$$ REFRESH PRODUCTION INTERCITY URL END

		$productionSlug = basename(trim((string) parse_url($productionPath, PHP_URL_PATH), '/'));
		if ($productionSlug === '') {
			return '';
		}
		$routeLanguage = $language !== '' ? $language : $this->lang;
		$languagePrefix = $routeLanguage !== $this->glob['CCpu']->mainLang ? rawurlencode($routeLanguage) . '/' : '';

		return rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/' . $languagePrefix . 'intercity-refresh-test/' . rawurlencode(rawurldecode($productionSlug)) . '/';
	}

	// $$$$$ Normalize numeric IDs, .php aliases, localized prefixes, and missing slashes to one reversible named test URL.
	private function getIntercityRefreshPreferredUrl(int $intercityId): string
	{
		$productionPaths = $this->glob['CCpu']->getURLs((int) ($GLOBALS['writelink']['intercity'] ?? 39), $intercityId);
		$preferredUrl = $this->buildIntercityRefreshUrl((string) ($productionPaths[$this->lang] ?? ''), $this->lang);
		if ($preferredUrl === '') {
			return '';
		}
		$queryString = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));

		return $preferredUrl . ($queryString !== '' ? '?' . $queryString : '');
	}

	// $$$$$ Assemble localized route content, fleet, FAQs, reviews, top airports, related routes, and production SEO data outside presentation templates.
	private function getIntercityRefreshData(int $intercityId): array
	{
		$route = $this->cdb->getone("SELECT a.id, a.title__ AS route_name, a.text_title__ AS title, a.text__ AS text, a.text1_title__ AS title1, a.text1__ AS text1, a.text2_title__ AS title2, a.text2__ AS text2, a.text3_title__ AS title3, a.text3__ AS text3, a.text4__ AS text4, a.page_title__ AS page_title, a.meta_d__ AS meta_d, a.meta_k__ AS meta_k, a.image, a.text1_file, a.text1_file_alt, a.text2_file, a.text2_file_alt, a.text3_file, a.text3_file_alt, a.text4_file, a.text4_file_alt, b.text__ AS banner_text FROM ws_inridecities AS a LEFT JOIN banner_text AS b ON a.id=b.page_id AND b.page_type='intercity' AND b.active='1' WHERE a.id=" . $intercityId . " AND a.active='1' LIMIT 1");
		if (empty($route)) {
			return [];
		}

		$intercityPageId = (int) ($GLOBALS['writelink']['intercity'] ?? 39);
		$productionPaths = $this->glob['CCpu']->getURLs($intercityPageId, $intercityId);
		if (empty($productionPaths[$this->lang])) {
			return [];
		}
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$absoluteProductionUrls = [];
		$stagedAlternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (empty($productionPaths[$languageCode])) {
				continue;
			}
			$absoluteProductionUrls[$languageCode] = $baseUrl . '/' . ltrim((string) $productionPaths[$languageCode], '/');
			$stagedAlternates[$languageCode] = $this->buildIntercityRefreshUrl((string) $productionPaths[$languageCode], (string) $languageCode);
		}

		$routeName = trim((string) (($route['route_name'] ?? '') ?: (($route['title'] ?? '') ?: ($route['page_title'] ?? ''))));
		$heroFile = '';
		$heroAlt = $routeName;
		foreach ([['image', ''], ['text1_file', 'text1_file_alt'], ['text2_file', 'text2_file_alt'], ['text3_file', 'text3_file_alt'], ['text4_file', 'text4_file_alt']] as $imageDefinition) {
			if (!empty($route[$imageDefinition[0]])) {
				$heroFile = (string) $route[$imageDefinition[0]];
				$heroAlt = (string) (($imageDefinition[1] !== '' ? ($route[$imageDefinition[1]] ?? '') : '') ?: $routeName);
				break;
			}
		}
		$route['route_name'] = $routeName;
		$route['hero_image'] = $heroFile !== '' ? $GLOBALS['uploadintercityurl'] . $heroFile : $GLOBALS['weburl'] . 'images/intercity-ride-banner.png';
		$route['hero_alt'] = $heroAlt;

		// $$$$$ Normalize all five legacy dashboard body/image pairings into a repeatable route-content contract.
		$blocks = [];
		$definitions = [
			['title' => 'title', 'body' => 'text', 'image' => 'text1_file', 'alt' => 'text1_file_alt'],
			['title' => 'title1', 'body' => 'text1', 'image' => 'text2_file', 'alt' => 'text2_file_alt'],
			['title' => 'title2', 'body' => 'text2', 'image' => 'text3_file', 'alt' => 'text3_file_alt'],
			['title' => 'title3', 'body' => 'text3', 'image' => 'text4_file', 'alt' => 'text4_file_alt'],
			['title' => '', 'body' => 'text4', 'image' => '', 'alt' => ''],
		];
		foreach ($definitions as $definition) {
			$body = trim((string) ($route[$definition['body']] ?? ''));
			if ($body === '') {
				continue;
			}
			$imageFile = $definition['image'] !== '' ? trim((string) ($route[$definition['image']] ?? '')) : '';
			$blocks[] = ['title' => $definition['title'] !== '' ? (string) ($route[$definition['title']] ?? '') : '', 'body' => $body, 'image' => $imageFile !== '' ? $GLOBALS['uploadintercityurl'] . $imageFile : '', 'alt' => (string) (($definition['alt'] !== '' ? ($route[$definition['alt']] ?? '') : '') ?: $routeName)];
		}
		// $$$$$ Intercity records share the same heading cleanup and responsive table wrappers as airport, service, and city records.
		$blocks = $this->normalizeRefreshLegacyContent($blocks)['blocks'];

		$cars = $this->cdb->getall("SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage, a.title__ AS title, a.text__ AS text, a.id, b.title__ AS title_category, c.title__ AS title_class FROM ws_cars a LEFT JOIN ws_lists_elements b ON a.category_id=b.id LEFT JOIN ws_lists_elements c ON a.class_id=c.id WHERE a.active=1 ORDER BY a.sort DESC");
		$faqs = $this->cdb->getall("SELECT id, title__ AS title, text__ AS text FROM ws_faq WHERE active='1' AND faq_title=" . $intercityId . " AND page_type='intercity' ORDER BY sort DESC, id ASC");
		$faqs = array_values(array_filter($faqs, static function (array $faq): bool {
			return trim(strip_tags((string) ($faq['title'] ?? ''))) !== '' && trim(strip_tags((string) ($faq['text'] ?? ''))) !== ''; })); // $$$$$ Visible route FAQs and FAQPage schema share the same non-empty localized records.
		$content = $this->getIntercityRefreshContentDefinition();
		$safeLang = mysqli_real_escape_string($this->db, $this->lang);

		$topAirports = $this->cdb->getall("SELECT a.id, a.title__ AS title, cpu.cpu AS production_cpu FROM ws_airports AS a INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . (int) ($GLOBALS['writelink']['airport'] ?? 24) . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active='1' AND a.top_airport='1' ORDER BY a.sort DESC, a.id DESC LIMIT 12");
		foreach ($topAirports as &$topAirport) {
			$topAirport['url'] = $this->buildAirportRefreshUrl((string) ($topAirport['production_cpu'] ?? '')); // $$$$$ Preserve the legacy top-airport section using localized staged airport URLs.
		}
		unset($topAirport);
		$topAirports = array_values(array_filter($topAirports, static function (array $record): bool {
			return !empty($record['url']); }));

		$relatedRoutes = $this->cdb->getall("SELECT a.id, a.title__ AS title, a.preview__ AS preview, a.text1_file, a.text1_file_alt, cpu.cpu AS production_cpu FROM ws_inridecities AS a INNER JOIN ws_cpu AS cpu ON cpu.page_id=" . $intercityPageId . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "' AND TRIM(cpu.cpu)<>'' WHERE a.active='1' AND a.id!=" . $intercityId . " ORDER BY a.sort DESC, a.id DESC LIMIT 8");
		foreach ($relatedRoutes as &$relatedRoute) {
			$relatedRoute['url'] = $this->buildIntercityRefreshUrl((string) ($relatedRoute['production_cpu'] ?? ''), $this->lang);
			$relatedRoute['production_url'] = $baseUrl . '/' . ltrim((string) ($relatedRoute['production_cpu'] ?? ''), '/');
			$relatedRoute['image_url'] = !empty($relatedRoute['text1_file']) ? $GLOBALS['uploadintercityurl'] . $relatedRoute['text1_file'] : '';
			$relatedRoute['image_alt'] = (string) (($relatedRoute['text1_file_alt'] ?? '') ?: ($relatedRoute['title'] ?? ''));
		}
		unset($relatedRoute);
		$relatedRoutes = array_values(array_filter($relatedRoutes, static function (array $record): bool {
			return !empty($record['url']); }));

		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'it' => 'it_IT', 'es' => 'es_ES', 'ru' => 'ru_RU'];
		$description = trim((string) ($route['meta_d'] ?? ''));
		if ($description === '') {
			$description = trim((string) preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) ($route['text'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
		}
		$canonical = (string) ($absoluteProductionUrls[$this->lang] ?? '');

		return [
			'intercityRefresh' => $route,
			'intercityContent' => $content,
			'intercityBlocks' => $blocks,
			'intercityCars' => $cars,
			'intercityFaqs' => $faqs,
			'intercityReviews' => array_values($content['reviews'] ?? []),
			'topIntercityAirports' => $topAirports,
			'relatedIntercities' => $relatedRoutes,
			'intercitySeo' => [
				'title' => trim((string) ($route['page_title'] ?? '')) ?: $routeName,
				'description' => $description,
				'keywords' => trim((string) ($route['meta_k'] ?? '')),
				'robots' => $this->refreshRobotsDirective(), // $$$$$ Production is indexable; preview remains noindex.
				'canonical' => $canonical,
				'alternates' => $absoluteProductionUrls,
				'staged_alternates' => $stagedAlternates,
				'x_default' => (string) ($absoluteProductionUrls[$mainLanguage] ?? $canonical),
				'image' => $route['hero_image'],
				'image_alt' => $heroAlt,
				'language' => $currentLanguage,
				'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
				'og_type' => 'website',
				'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
				'home_url' => $baseUrl . '/' . ltrim((string) ($this->glob['defaultLinks']['home'] ?? '/'), '/'),
				'cities_url' => $baseUrl . '/' . ltrim((string) ($this->glob['defaultLinks']['morecity'] ?? '/cities/'), '/'),
				'route_name' => $routeName,
				'service_type' => (string) ($content['terms']['hero_badge']['value'] ?? 'Private intercity transfer'),
				'faqs' => $faqs,
			],
		];
	}

	// $$$$$ REFRESH PRODUCTION FLEET DATA START
	// The fleet page keeps the legacy ws_cars source and only resolves presentation values here;
	// templates/ourfleet.php and templates/partials/shared-refresh/fleet.php stay untouched.
	private function getFleetRefreshContentDefinition(): array
	{
		$configPath = dirname(__DIR__) . '/config/fleet-refresh-content.php';
		$definition = is_file($configPath) ? require $configPath : ['terms' => []];

		return $this->resolveRefreshContentDefinition($definition);
	}

	// $$$$$ Normalize an admin-defined class title into a stable config lookup key.
	private function normalizeFleetClassKey(string $value): string
	{
		return strtolower(trim((string) preg_replace('/\s+/u', ' ', (string) preg_replace('/[^A-Za-z0-9]+/', ' ', $value))));
	}

	// $$$$$ Decode stored entities once so the fleet templates escape plain final output.
	private function normalizeFleetText($value): string
	{
		$text = (string) $value;
		for ($pass = 0; $pass < 3; $pass++) {
			$decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
			if ($decoded === $text) {
				break;
			}
			$text = $decoded;
		}

		return trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
	}

	// $$$$$ Assemble the refreshed fleet payload from the authoritative car table without changing legacy SQL ownership.
	private function getFleetRefreshData(bool $staged = false): array
	{
		$content = $this->getFleetRefreshContentDefinition();
		$cars = $this->cdb->getall("SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage, a.title__ AS title, a.text__ AS text, a.id, b.title__ AS title_category, c.title__ AS title_class FROM ws_cars a LEFT JOIN ws_lists_elements b ON a.category_id=b.id LEFT JOIN ws_lists_elements c ON a.class_id=c.id WHERE a.active=1 ORDER BY a.sort DESC");
		$featureMap = is_array($content['vehicle_features'] ?? null) ? $content['vehicle_features'] : [];
		$badgeMap = is_array($content['vehicle_badges'] ?? null) ? $content['vehicle_badges'] : [];
		$vehicles = [];
		foreach ($cars as $car) {
			// $classTitle = $this->normalizeFleetText(($car['title_category'] ?? '') ?: ($car['title_class'] ?? ''));
			$classTitle = $this->normalizeFleetText($car['title_class'] ?? '');
			$vehicleName = $this->normalizeFleetText($car['title'] ?? '');
			$classKey = $this->normalizeFleetClassKey($classTitle);
			$features = [];
			foreach ((array) ($featureMap[$classKey] ?? ($featureMap['default'] ?? [])) as $featureKey) {
				$featureValue = $this->normalizeFleetText($content['terms'][$featureKey]['value'] ?? '');
				if ($featureValue !== '') {
					$features[] = $featureValue;
				}
			}
			$badge = [];
			if (!empty($badgeMap[$classKey]['term'])) {
				$badgeValue = $this->normalizeFleetText($content['terms'][$badgeMap[$classKey]['term']]['value'] ?? '');
				if ($badgeValue !== '') {
					$badge = ['label' => $badgeValue, 'icon' => (string) ($badgeMap[$classKey]['icon'] ?? 'star')];
				}
			}
			$priceFrom = isset($car['minimum_price']) && (float) $car['minimum_price'] > 0
				? (function_exists('price_format') ? price_format($car['minimum_price']) : number_format((float) $car['minimum_price'], 2))
				: '';
			$vehicles[] = [
				'id' => (int) ($car['id'] ?? 0),
				'class_name' => $classTitle,
				'vehicle_name' => $vehicleName,
				'description' => $this->normalizeFleetText($car['text'] ?? ''),
				'image_url' => !empty($car['image']) ? $GLOBALS['carurl'] . $car['image'] : $GLOBALS['weburl'] . 'images/grandlane-image-placeholder.svg',
				'capacity' => (int) ($car['capacity'] ?? 0),
				'luggage' => (int) ($car['luggage'] ?? 0), // $$$$$ Luggage stays numeric for the booking form contract.
				'price_from' => $priceFrom,
				'features' => $features,
				'badge' => $badge,
			];
		}

		// $$$$$ Reuse the admin-managed homepage journey highlights so the fleet zigzag stays dashboard-editable.
		$journeyLimit = max(1, (int) ($content['repeaters']['journey_highlights']['limit'] ?? 6));
		$journeyRows = $this->cdb->getall("SELECT id, image, image_side,
			COALESCE(NULLIF(eyebrow__, ''), eyebrow_en) AS eyebrow,
			COALESCE(NULLIF(title__, ''), title_en) AS title,
			COALESCE(NULLIF(description__, ''), description_en) AS description,
			COALESCE(NULLIF(bullet_1__, ''), bullet_1_en) AS bullet_1,
			COALESCE(NULLIF(bullet_2__, ''), bullet_2_en) AS bullet_2,
			COALESCE(NULLIF(bullet_3__, ''), bullet_3_en) AS bullet_3,
			COALESCE(NULLIF(image_alt__, ''), image_alt_en) AS image_alt
			FROM ws_home_journey_highlights WHERE active=1 ORDER BY sort DESC, id ASC LIMIT " . $journeyLimit);
		$journeyHighlights = [];
		foreach ($journeyRows as $journeyRow) {
			$journeyTitle = $this->normalizeFleetText($journeyRow['title'] ?? '');
			if ($journeyTitle === '') {
				continue; // $$$$$ Never render an admin row without a headline.
			}
			$journeyBullets = [];
			foreach (['bullet_1', 'bullet_2', 'bullet_3'] as $journeyBulletField) {
				$journeyBullet = $this->normalizeFleetText($journeyRow[$journeyBulletField] ?? '');
				if ($journeyBullet !== '') {
					$journeyBullets[] = $journeyBullet;
				}
			}
			$journeyHighlights[] = [
				'image_side' => ($journeyRow['image_side'] ?? 'left') === 'right' ? 'right' : 'left',
				'image_url' => !empty($journeyRow['image']) ? $GLOBALS['weburl'] . 'upload/home-journey-highlights/' . $journeyRow['image'] : '',
				'image_alt' => $this->normalizeFleetText(($journeyRow['image_alt'] ?? '') ?: $journeyTitle),
				'eyebrow' => $this->normalizeFleetText($journeyRow['eyebrow'] ?? ''),
				'title' => $journeyTitle,
				'description' => $this->normalizeFleetText($journeyRow['description'] ?? ''),
				'bullets' => $journeyBullets,
			];
		}

		$page = $this->cdb->getone("SELECT id, title__ AS title, page_title__ AS page_title, meta_d__ AS meta_d, meta_k__ AS meta_k, text__ AS text FROM ws_pages WHERE name='ourfleet' LIMIT 1");
		if (empty($page)) {
			$page = ['id' => 0, 'title' => 'Our Fleet']; // $$$$$ Keep the refreshed page renderable when an older database has no fleet page row.
		}

		return [
			'fleetPage' => $page,
			'fleetContent' => $content,
			'fleetVehicles' => $vehicles,
			'fleetJourneyHighlights' => $journeyHighlights, // $$$$$ Shared homepage zigzag payload.
			'fleetSeo' => $this->getFleetRefreshSeoData($page, $vehicles, $content, $staged),
		];
	}

	// $$$$$ Build production-only fleet metadata and hreflang URLs from the localized ws_pages record.
	private function getFleetRefreshSeoData(array $page, array $vehicles, array $content, bool $staged = false): array
	{
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$pageId = (int) ($page['id'] ?? 0);
		$productionPaths = $pageId > 0 ? $this->glob['CCpu']->getURLs($pageId, 0) : [];
		$currentProductionPath = (string) ($productionPaths[$this->lang] ?? ($this->glob['defaultLinks']['ourfleet'] ?? ''));
		if ($currentProductionPath === '') {
			$currentProductionPath = $this->lang === $this->glob['CCpu']->mainLang ? '/ourfleet/' : '/' . rawurlencode($this->lang) . '/ourfleet/'; // $$$$$ Keep canonical output on a production path when no page row or URL map entry exists.
		}
		$productionPaths[$this->lang] = $currentProductionPath;
		$alternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (!empty($productionPaths[$languageCode])) {
				$alternates[$languageCode] = $baseUrl . '/' . ltrim((string) $productionPaths[$languageCode], '/');
			}
		}
		$description = $this->normalizeFleetText($page['meta_d'] ?? '');
		if ($description === '') {
			$description = $this->normalizeFleetText($page['text'] ?? '');
		}
		if ($description === '') {
			$description = $this->normalizeFleetText($content['terms']['hero_description']['value'] ?? '');
		}
		if (function_exists('mb_strlen') && mb_strlen($description, 'UTF-8') > 160) {
			$description = rtrim(mb_substr($description, 0, 157, 'UTF-8')) . '...';
		} elseif (strlen($description) > 160) {
			$description = rtrim(substr($description, 0, 157)) . '...';
		}
		// $$$$$ ws_pages has no image columns, so the social image falls back to the first active vehicle or the site logo.
		$image = (string) (($vehicles[0]['image_url'] ?? '') ?: ($GLOBALS['logoimage'] ?? ''));
		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'it' => 'it_IT', 'es' => 'es_ES', 'ru' => 'ru_RU'];
		$pageName = $this->normalizeFleetText(($page['title'] ?? '') ?: 'Our Fleet');

		return [
			'title' => $this->normalizeFleetText($page['page_title'] ?? '') ?: $pageName . ' | Grandlane Transfer',
			'description' => $description,
			'keywords' => $this->normalizeFleetText($page['meta_k'] ?? ''),
			'robots' => $staged ? 'noindex, follow' : $this->refreshRobotsDirective(), // $$$$$ The staged review route stays noindex while the production route keeps the flag-driven directive.
			'canonical' => $baseUrl . '/' . ltrim($currentProductionPath, '/'),
			'alternates' => $alternates,
			'x_default' => (string) ($alternates[$mainLanguage] ?? ''),
			'language' => $currentLanguage,
			'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
			'og_type' => 'website',
			'image' => $image,
			'image_alt' => $pageName,
			'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
			'home_url' => $baseUrl . '/' . ltrim((string) ($this->glob['defaultLinks']['home'] ?? '/'), '/'),
			'page_name' => $pageName,
			'vehicles_count' => count($vehicles),
		];
	}

	private function renderProductionFleetRefresh(): string
	{
		$data = $this->getFleetRefreshData();
		if (empty($data)) {
			return $this->refreshNotFound();
		}

		return $this->glob['templates']->render('fleet-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}
	// $$$$$ REFRESH PRODUCTION FLEET DATA END

	// $$$$$ REFRESH PRODUCTION INTERNAL RENDERERS START
	private function refreshNotFound(): string
	{
		return json_encode(['type' => '404']);
	}

	private function renderProductionAirportRefresh(): string
	{
		$airportId = (int) ($this->glob['pageData']['elem_id'] ?? 0);
		$data = $airportId > 0 ? $this->getAirportRefreshData($airportId) : [];
		if (empty($data)) {
			return $this->refreshNotFound();
		}

		return $this->glob['templates']->render('airport-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}

	private function renderProductionServiceRefresh(): string
	{
		$serviceId = (int) ($this->glob['pageData']['elem_id'] ?? 0);
		$data = $serviceId > 0 ? $this->getServiceRefreshData($serviceId) : [];
		if (empty($data)) {
			return $this->refreshNotFound();
		}

		return $this->glob['templates']->render('services-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}

	private function renderProductionDestinationsRefresh(): string
	{
		$data = $this->getDestinationsRefreshData();
		if (empty($data)) {
			return $this->refreshNotFound();
		}

		return $this->glob['templates']->render('destinations-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}

	private function renderProductionCitiesRefresh(): string
	{
		$data = $this->getCitiesRefreshData();
		if (empty($data)) {
			return $this->refreshNotFound();
		}

		return $this->glob['templates']->render('cities-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}

	private function renderProductionCityRefresh(): string
	{
		$cityId = (int) ($this->glob['pageData']['elem_id'] ?? 0);
		$data = $cityId > 0 ? $this->getCityRefreshScaffoldData($cityId) : [];
		if (empty($data)) {
			return $this->refreshNotFound();
		}

		return $this->glob['templates']->render('city-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}

	private function renderProductionIntercityRefresh(): string
	{
		$intercityId = (int) ($this->glob['pageData']['elem_id'] ?? 0);
		$data = $intercityId > 0 ? $this->getIntercityRefreshData($intercityId) : [];
		if (empty($data)) {
			return $this->refreshNotFound();
		}

		return $this->glob['templates']->render('intercity-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}
	// $$$$$ REFRESH PRODUCTION INTERNAL RENDERERS END

	public function homefigmatest()
	{
		$query = "SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage , a.title__ AS title , a.text__ AS text , a.id, b.title__ as title_category,c.title__ as title_class FROM ws_cars a left join ws_lists_elements b on a.category_id=b.id left join ws_lists_elements c on a.class_id=c.id  WHERE a.active=1 ORDER BY a.sort DESC";
		$cars = $this->cdb->getall($query);

		$safeLang = mysqli_real_escape_string($this->db, $this->lang);
		$query = "SELECT
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id,
			a.title_" . $this->lang . " as title,
			cpu.cpu AS airport_cpu
			FROM ws_airports as a
			LEFT JOIN ws_cpu AS cpu ON cpu.page_id=" . (int) ($GLOBALS['writelink']['airport'] ?? 24) . " AND cpu.elem_id=a.id AND cpu.lang='" . $safeLang . "'
			WHERE a.active='1' and a.top_airport='1'";
		$airportData = $this->cdb->getall($query);
		foreach ($airportData as &$airportRow) {
			$airportRow['refresh_url'] = $this->buildAirportRefreshUrl((string) ($airportRow['airport_cpu'] ?? '')); // $$$$$ Home airport cards link directly to localized named refresh routes.
		}
		unset($airportRow);
		$airportData = array_values(array_filter($airportData, static function (array $airportRow): bool {
			return !empty($airportRow['refresh_url']);
		}));

		// $$$$$ Supply the complete localized/admin-backed refresh payload without changing the current template output yet.
		$homeRefreshData = $this->getHomeRefreshData();
		return $this->glob['templates']->render('home-figma-test', array_merge(['company' => 'Jonathan', 'title' => ($this->glob['pageData']['page_title'] ?? $GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'), 'link' => $this->glob['defaultLinks'], 'cars' => $cars, 'topairport' => $airportData], $homeRefreshData)); // $$$$$ Production title follows the active-language page metadata.
	}

	public function airportrefreshtest()
	{
		$airportId = $this->resolveAirportRefreshId($this->glob['pageData']['airport_refresh_identifier'] ?? '');
		if ($airportId <= 0) {
			return json_encode(array('type' => '404', 'refreshContent' => $this->getAirportRefreshContentDefinition())); // $$$$$ Keep the refresh 404 header on the shared language contract.
		}

		$airportRefreshData = $this->getAirportRefreshData($airportId);
		if (empty($airportRefreshData)) {
			return json_encode(array('type' => '404', 'refreshContent' => $this->getAirportRefreshContentDefinition())); // $$$$$ Keep the refresh 404 header on the shared language contract.
		}

		$preferredUrl = $this->getAirportRefreshPreferredUrl($airportId);
		if ($preferredUrl === '') {
			return json_encode(array('type' => '404', 'refreshContent' => $this->getAirportRefreshContentDefinition())); // $$$$$ Keep the refresh 404 header on the shared language contract.
		}
		$currentPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/');
		$preferredPath = (string) (parse_url($preferredUrl, PHP_URL_PATH) ?: '/');
		if ($currentPath !== $preferredPath) {
			return json_encode(array('type' => 'redirect', 'status' => 302, 'data' => $preferredUrl)); // $$$$$ Test-route normalization is temporary, so use 302 rather than a permanent redirect.
		}

		return $this->glob['templates']->render('airport-refresh-test', array_merge(['link' => $this->glob['defaultLinks']], $airportRefreshData)); // $$$$$ Isolated airport refresh test template; production airport.php remains untouched.
	}

	public function servicesrefreshtest()
	{
		// $$$$$ Resolve the staged detail from an ID or current-language production slug without invoking the production service template.
		$serviceId = $this->resolveServiceRefreshId($this->glob['pageData']['service_refresh_identifier'] ?? '');
		$refreshContent = $this->getServiceRefreshContentDefinition();
		if ($serviceId <= 0) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}

		$serviceRefreshData = $this->getServiceRefreshData($serviceId); // $$$$$ Controller owns all staged service queries and normalization.
		if (empty($serviceRefreshData)) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]); // $$$$$ Inactive and missing staged services return a genuine 404 result.
		}

		$preferredUrl = $this->getServiceRefreshPreferredUrl($serviceId);
		if ($preferredUrl === '') {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]); // $$$$$ Do not stage a service that lacks a localized production slug.
		}
		$currentPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/');
		$preferredPath = (string) (parse_url($preferredUrl, PHP_URL_PATH) ?: '/');
		if ($currentPath !== $preferredPath) {
			return json_encode(['type' => 'redirect', 'status' => 302, 'data' => $preferredUrl]); // $$$$$ Temporary staging normalization uses a reversible 302 redirect.
		}

		return $this->glob['templates']->render('services-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $serviceRefreshData)); // $$$$$ Pass the complete controller-owned payload to the isolated presentation template.
	}

	public function destinationsrefreshtest()
	{
		// $$$$$ The directory has no detail identifier; it renders only when the production page record is available.
		$refreshContent = $this->getDestinationsRefreshContentDefinition();
		if (!empty($this->glob['pageData']['destinations_refresh_invalid_path'])) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]); // $$$$$ Malformed or unsupported-language namespace URLs return the dedicated staged 404.
		}
		$destinationsRefreshData = $this->getDestinationsRefreshData();
		if (empty($destinationsRefreshData)) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}

		$preferredUrl = $this->getDestinationsRefreshPreferredUrl();
		$currentPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/');
		$preferredPath = (string) (parse_url($preferredUrl, PHP_URL_PATH) ?: '/');
		if ($currentPath !== $preferredPath) {
			return json_encode(['type' => 'redirect', 'status' => 302, 'data' => $preferredUrl]); // $$$$$ Normalize .php and missing-slash aliases with a reversible staging redirect.
		}

		return $this->glob['templates']->render('destinations-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $destinationsRefreshData)); // $$$$$ Keep the live destinations template and controller action untouched.
	}

	// $$$$$ Render only the isolated city listing scaffold and keep the live morecity action unchanged.
	public function citiesrefreshtest()
	{
		$refreshContent = $this->getCitiesRefreshContentDefinition();
		if (!empty($this->glob['pageData']['cities_refresh_invalid_path'])) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}

		$preferredUrl = $this->getCitiesRefreshPreferredUrl();
		$currentPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/');
		$preferredPath = (string) (parse_url($preferredUrl, PHP_URL_PATH) ?: '/');
		if ($currentPath !== $preferredPath) {
			return json_encode(['type' => 'redirect', 'status' => 302, 'data' => $preferredUrl]);
		}

		$citiesRefreshData = $this->getCitiesRefreshData();
		if (empty($citiesRefreshData)) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]); // $$$$$ Missing localized listing metadata produces a genuine staged 404.
		}

		return $this->glob['templates']->render('cities-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $citiesRefreshData)); // $$$$$ Templates receive only normalized controller-owned listing data.
	}

	// $$$$$ Resolve and render an isolated city detail scaffold without invoking or changing footercity().
	public function cityrefreshtest()
	{
		$refreshContent = $this->getCityRefreshContentDefinition();
		if (!empty($this->glob['pageData']['city_refresh_invalid_path'])) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}

		$cityId = $this->resolveCityRefreshId($this->glob['pageData']['city_refresh_identifier'] ?? '');
		if ($cityId <= 0) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}
		$cityRefreshData = $this->getCityRefreshScaffoldData($cityId);
		if (empty($cityRefreshData)) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}

		$preferredUrl = $this->getCityRefreshPreferredUrl($cityId);
		if ($preferredUrl === '') {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}
		$currentPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/');
		$preferredPath = (string) (parse_url($preferredUrl, PHP_URL_PATH) ?: '/');
		if ($currentPath !== $preferredPath) {
			return json_encode(['type' => 'redirect', 'status' => 302, 'data' => $preferredUrl]);
		}

		return $this->glob['templates']->render('city-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $cityRefreshData)); // $$$$$ Full city content, SEO, fleet, FAQ, reviews, and related records remain controller-owned.
	}

	// $$$$$ Resolve and render the isolated page-ID-39 redesign without invoking or changing the live intercity() action.
	public function intercityrefreshtest()
	{
		$refreshContent = $this->getIntercityRefreshContentDefinition();
		if (!empty($this->glob['pageData']['intercity_refresh_invalid_path'])) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}

		$intercityId = $this->resolveIntercityRefreshId($this->glob['pageData']['intercity_refresh_identifier'] ?? '');
		if ($intercityId <= 0) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}
		$intercityRefreshData = $this->getIntercityRefreshData($intercityId);
		if (empty($intercityRefreshData)) {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}

		$preferredUrl = $this->getIntercityRefreshPreferredUrl($intercityId);
		if ($preferredUrl === '') {
			return json_encode(['type' => '404', 'refreshContent' => $refreshContent]);
		}
		$currentPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/');
		$preferredPath = (string) (parse_url($preferredUrl, PHP_URL_PATH) ?: '/');
		if ($currentPath !== $preferredPath) {
			return json_encode(['type' => 'redirect', 'status' => 302, 'data' => $preferredUrl]); // $$$$$ Temporary staging normalization remains reversible.
		}

		return $this->glob['templates']->render('intercity-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $intercityRefreshData)); // $$$$$ Templates receive only normalized controller-owned route data.
	}
	// $$$$$

	public function faq()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks']]);
	}


	private function gauth($usertype)
	{
		$this->gClient = new Google_Client();
		$this->gClient->setApplicationName('Grandlane Transfer');
		$this->gClient->setClientId(GOOGLE_CLIENT_ID);
		$this->gClient->setClientSecret(GOOGLE_CLIENT_SECRET);
		$this->gClient->setState(base64_encode($usertype));
		$this->gClient->setRedirectUri($GLOBALS['weburl'] . 'gmail/login.php');
		$this->gClient->addScope("email");
		$this->gClient->addScope("profile");
		$this->google_oauthV2 = new Google_Service_Oauth2($this->gClient);

		if (isset($_SESSION['gmail']['code'])) {
			$this->gClient->authenticate($_SESSION['gmail']['code']);
			$_SESSION['gmail']['token'] = $this->gClient->getAccessToken();
		}

		if (isset($_SESSION['gmail']['token'])) {
			$this->gClient->setAccessToken($_SESSION['gmail']['token']);
		}

		if ($this->gClient->getAccessToken()) {
			// Get user profile data from google 
			$gpUserProfile = $this->google_oauthV2->userinfo->get();

			// Getting user profile info 
			$gpUserData = array();
			$gpUserData['oauth_uid'] = !empty($gpUserProfile['id']) ? $gpUserProfile['id'] : '';
			$gpUserData['first_name'] = !empty($gpUserProfile['given_name']) ? $gpUserProfile['given_name'] : '';
			$gpUserData['last_name'] = !empty($gpUserProfile['family_name']) ? $gpUserProfile['family_name'] : '';
			$gpUserData['email'] = !empty($gpUserProfile['email']) ? $gpUserProfile['email'] : '';
			$gpUserData['solutation'] = !empty($gpUserProfile['gender']) ? ($gpUserProfile['gender'] == "male" ? 'men' : 'women') : null;

			// Insert or update user data to the database 
			$gpUserData['oauth_provider'] = 'google';
			$gpUserData['type'] = $usertype;

			$userData = $this->checkUser($gpUserData);

			unset($_SESSION['gmail']);
			// Storing user data in the session
			if (!empty($userData)) {
				$_SESSION['user'] = $userData;
			}
			header("location:" . $this->glob['defaultLinks']['signin']);
		}

	}


	function checkUser($data = array())
	{
		if (!empty($data)) {
			// Check whether the user already exists in the database 
			$checkQuery = "SELECT * FROM ws_clients WHERE oauth_provider = '" . $data['oauth_provider'] . "' AND oauth_uid = '" . $data['oauth_uid'] . "'";

			$userData = mysqli_query($this->db, $checkQuery);

			// Add modified time to the data array 
			if (!array_key_exists('modified', $data)) {
				$data['modified'] = date("Y-m-d H:i:s");
			}
			if (mysqli_num_rows($userData) > 0) {

				// Prepare column and value format 
				$colvalSet = '';
				$i = 0;
				foreach ($data as $key => $val) {
					$pre = ($i > 0) ? ', ' : '';
					$colvalSet .= $pre . $key . "='" . $this->db->real_escape_string($val) . "'";
					$i++;
				}
				$whereSql = " WHERE oauth_provider = '" . $data['oauth_provider'] . "' AND oauth_uid = '" . $data['oauth_uid'] . "'";

				// Update user data in the database 
				$query = "UPDATE ws_clients SET " . $colvalSet . $whereSql;
				$this->cdb->q($query);
			} else {
				// Add created time to the data array 
				if (!array_key_exists('created', $data)) {
					$data['created'] = date("Y-m-d H:i:s");
				}
				// Prepare column and value format 
				$columns = $values = '';
				$i = 0;
				foreach ($data as $key => $val) {
					$pre = ($i > 0) ? ', ' : '';
					$columns .= $pre . $key;
					$values .= $pre . "'" . $this->db->real_escape_string($val) . "'";
					$i++;
				}
				// Insert user data in the database 
				$query = "INSERT INTO ws_clients (" . $columns . ") VALUES (" . $values . ")";
				$insert = $this->cdb->q($query);
				;
			}
			$userData = $this->cdb->getone($checkQuery);
		}

		// Return user data 
		return !empty($userData) ? $userData : false;
	}

	public function signin()
	{
		$this->gauth('client');
		$Elem = array();
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks'], 'auth' => $this->gClient->createAuthUrl()]);
	}

	public function dsignin()
	{
		$this->gauth('driver');
		$Elem = array();
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks']]);
	}

	public function forget()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks']]);
	}

	public function logout()
	{
		session_destroy();
		header("location:" . $this->glob['defaultLinks']['signin']);
	}


	public function signup()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks']]);
	}

	public function contact()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks']]);
	}

	public function about()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks']]);
	}

	public function fleetrefreshtest()
	{
		// $$$$$ Staged fleet review route: real production links and canonical output, noindex robots only.
		$GLOBALS['grandlaneRefreshProductionMode'] = true; // $$$$$ Keep navigation, booking and CTA links on the live localized routes while reviewing.
		$data = $this->getFleetRefreshData(true);

		return $this->glob['templates']->render('fleet-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}

	public function impressum()
	{
		// $$$$$ Static legal page rendered on the refreshed blue shell without a ws_cpu record.
		$this->refreshProductionMode = true;
		$GLOBALS['grandlaneRefreshShellEnabled'] = true;
		$GLOBALS['grandlaneRefreshProductionMode'] = true; // $$$$$ Keep navigation, footer and language links on the live localized routes.
		$this->prepareRefreshShellData();

		$mainLang = (string) ($this->glob['CCpu']->mainLang ?? '');
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$languagePrefix = $this->lang !== '' && $this->lang !== $mainLang ? rawurlencode((string) $this->lang) . '/' : '';
		$canonical = $baseUrl . '/' . $languagePrefix . 'impressum/';
		$alternates = [];
		foreach (array_keys((array) ($this->glob['CCpu']->langList ?? [])) as $languageCode) {
			$alternatePrefix = (string) $languageCode !== $mainLang ? rawurlencode((string) $languageCode) . '/' : '';
			$alternates[(string) $languageCode] = $baseUrl . '/' . $alternatePrefix . 'impressum/';
		}
		$seo = [
			'title' => 'Impressum | Grandlane Transfer',
			'description' => 'Legal company details for Grandlane Transfer: company information, registered address, phone, email and registration details.',
			'canonical' => $canonical,
			'robots' => 'index, follow',
			'alternates' => $alternates,
			'x_default' => $alternates[$mainLang] ?? $canonical,
		];

		return $this->glob['templates']->render('impressum', [
			'link' => $this->glob['defaultLinks'],
			'seo' => $seo,
			'content' => ['terms' => []],
		]);
	}

	public function ourfleet()
	{
		// $$$$$ REFRESH PRODUCTION FLEET ACTION START
		if ($this->refreshProductionMode) {
			return $this->renderProductionFleetRefresh();
		}
		// $$$$$ REFRESH PRODUCTION FLEET ACTION END

		$query = "SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage , a.title__ AS title , a.text__ AS text , a.id, b.title__ as title_category,c.title__ as title_class FROM ws_cars a left join ws_lists_elements b on a.category_id=b.id left join ws_lists_elements c on a.class_id=c.id  WHERE a.active=1 ORDER BY a.sort DESC";
		$cars = $this->cdb->getall($query);
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks'], 'cars' => $cars]);
	}

	public function destinations()
	{
		// $$$$$ REFRESH PRODUCTION DESTINATIONS ACTION START
		if ($this->refreshProductionMode) {
			return $this->renderProductionDestinationsRefresh();
		}
		// $$$$$ REFRESH PRODUCTION DESTINATIONS ACTION END

		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function morecity()
	{
		// $$$$$ REFRESH PRODUCTION CITIES ACTION START
		if ($this->refreshProductionMode) {
			return $this->renderProductionCitiesRefresh();
		}
		// $$$$$ REFRESH PRODUCTION CITIES ACTION END

		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function airport()
	{
		// $$$$$ REFRESH PRODUCTION AIRPORT ACTION START
		if ($this->refreshProductionMode) {
			return $this->renderProductionAirportRefresh();
		}
		// $$$$$ REFRESH PRODUCTION AIRPORT ACTION END

		$query = "SELECT 
			a.country_id,
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id, 
			a.title_" . $this->lang . ",
			a.text_title_" . $this->lang . " as title,
			a.text_" . $this->lang . " as text,
			a.text1_title_" . $this->lang . " as title1,
			a.text1_" . $this->lang . " as text1,			
			a.text2_title_" . $this->lang . " as title2,
			a.text2_" . $this->lang . " as text2,			
			a.text3_title_" . $this->lang . " as title3,
			a.text3_" . $this->lang . " as text3,									
			a.text4_" . $this->lang . " as text4,									
			a.page_title_" . $this->lang . " AS page_title, 
			a.meta_d_" . $this->lang . " AS meta_d,
			a.meta_k_" . $this->lang . " AS meta_k, 			
			b.text_" . $this->lang . " as banner_text 
			FROM ws_airports as a left join banner_text AS b on (a.id=b.page_id and b.page_type='airport' and b.active='1') WHERE  a.`id` = " . $this->glob['pageData']['elem_id'] . " and a.active='1'  LIMIT 1  ";
		// echo $query;die;
		$airportData = mysqli_query($this->db, $query);
		if (mysqli_num_rows($airportData) === 1) {
			$RealPAGE = mysqli_fetch_assoc($airportData);
			// echo "<pre>";
			// print_r($RealPAGE);die;
			// $bannerDAta=mysqli_query($this->db,"SELECT text_".$this->lang." as text FROM banner_text where page_id ='".$RealPAGE['id']."' and page_type='airport'");
			// $bannerDAta = mysqli_fetch_assoc($bannerDAta); 		


			return $this->glob['templates']->render($this->glob['pageData']['template'], ['company' => 'Jonathan', 'title' => 'Jonathan', 'link' => $this->glob['defaultLinks'], 'page_data' => $RealPAGE]);
		} else {
			return json_encode(array('type' => '404'));
		}
	}

	public function footercity()
	{
		// $$$$$ REFRESH PRODUCTION CITY ACTION START
		if ($this->refreshProductionMode) {
			return $this->renderProductionCityRefresh();
		}
		// $$$$$ REFRESH PRODUCTION CITY ACTION END

		$query = "SELECT 			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id, 
			a.title_" . $this->lang . ",
			a.text_title_" . $this->lang . " as title,
			a.text_" . $this->lang . " as text,
			a.text1_title_" . $this->lang . " as title1,
			a.text1_" . $this->lang . " as text1,			
			a.text2_title_" . $this->lang . " as title2,
			a.text2_" . $this->lang . " as text2,			
			a.text3_title_" . $this->lang . " as title3,
			a.text3_" . $this->lang . " as text3,									
			a.text4_" . $this->lang . " as text4,									
			a.page_title_" . $this->lang . " AS page_title, 
			a.meta_d_" . $this->lang . " AS meta_d,
			a.meta_k_" . $this->lang . " AS meta_k, 			
			b.text_" . $this->lang . " as banner_text 
			FROM ws_footer_cities as a left join banner_text AS b on (a.id=b.page_id and b.page_type='city' and b.active='1') WHERE  a.`id` = " . $this->glob['pageData']['elem_id'] . " and a.active='1'  LIMIT 1  ";
		// echo $query;die;
		$airportData = mysqli_query($this->db, $query);
		if (mysqli_num_rows($airportData) === 1) {
			$RealPAGE = mysqli_fetch_assoc($airportData);
			// echo "<pre>";
			// print_r($RealPAGE);die;
			// $bannerDAta=mysqli_query($this->db,"SELECT text_".$this->lang." as text FROM banner_text where page_id ='".$RealPAGE['id']."' and page_type='airport'");
			// $bannerDAta = mysqli_fetch_assoc($bannerDAta); 		


			return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'page_data' => $RealPAGE]);
		} else {
			return json_encode(array('type' => '404'));
		}
	}

	public function intercity()
	{
		// $$$$$ REFRESH PRODUCTION INTERCITY ACTION START
		if ($this->refreshProductionMode) {
			return $this->renderProductionIntercityRefresh();
		}
		// $$$$$ REFRESH PRODUCTION INTERCITY ACTION END

		$query = "SELECT 			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id, 
			a.title_" . $this->lang . ",
			a.text_title_" . $this->lang . " as title,
			a.text_" . $this->lang . " as text,
			a.text1_title_" . $this->lang . " as title1,
			a.text1_" . $this->lang . " as text1,			
			a.text2_title_" . $this->lang . " as title2,
			a.text2_" . $this->lang . " as text2,			
			a.text3_title_" . $this->lang . " as title3,
			a.text3_" . $this->lang . " as text3,									
			a.text4_" . $this->lang . " as text4,									
			a.page_title_" . $this->lang . " AS page_title, 
			a.meta_d_" . $this->lang . " AS meta_d,
			a.meta_k_" . $this->lang . " AS meta_k, 			
			b.text_" . $this->lang . " as banner_text 
			FROM ws_inridecities as a left join banner_text AS b on (a.id=b.page_id and b.page_type='intercity' and b.active='1') WHERE  a.`id` = " . $this->glob['pageData']['elem_id'] . " and a.active='1'  LIMIT 1  ";
		// echo $query;die;
		$airportData = mysqli_query($this->db, $query);
		if (mysqli_num_rows($airportData) === 1) {
			$RealPAGE = mysqli_fetch_assoc($airportData);
			// echo "<pre>";
			// print_r($RealPAGE);die;
			// $bannerDAta=mysqli_query($this->db,"SELECT text_".$this->lang." as text FROM banner_text where page_id ='".$RealPAGE['id']."' and page_type='airport'");
			// $bannerDAta = mysqli_fetch_assoc($bannerDAta); 		

			$query = "SELECT 			
			a.image,
			a.text1_file,
			a.text2_file,
			a.text3_file,
			a.text4_file,
			a.text1_file_alt,
			a.text2_file_alt,
			a.text3_file_alt,
			a.text4_file_alt,
			a.id, 
			a.title_" . $this->lang . " as title 
			FROM ws_airports as a where a.active='1' and a.top_airport='1'";
			$airportData = $this->cdb->getall($query);

			return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'page_data' => $RealPAGE, 'topairport' => $airportData]);
		} else {
			return json_encode(array('type' => '404'));
		}
	}

	public function blog()
	{
		// print_r($this->glob['pageData']);
		// print_r($this->glob['CCpu']);
		// die;
		$query = "SELECT id FROM ws_news WHERE active='1'"; // $$$$$ Paginate the same active blog records that the listing actually renders.
		$Paginator = pagination($query, 10);
		$query = "SELECT 							
			a.id, 		
			a.page_title_" . $this->lang . " AS page_title,			
			a.title_" . $this->lang . ",			
			a.text_" . $this->lang . " as text,
			a.image,
			a.date,
			b.cpu
			FROM ws_news as a left join ws_cpu as b on (b.elem_id=a.id and b.page_id=25 and b.lang='" . $this->lang . "') WHERE a.active='1'  ORDER BY id DESC LIMIT " . $Paginator['from'] . ", " . $Paginator['per_page'];
		// echo $query;die;
		$blogelement = $this->cdb->getall($query);
		// print_r($blogelement);die;		
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'Paginator' => $Paginator, 'blogelement' => $blogelement]);
	}

	public function blogdetail()
	{
		$query = "SELECT id FROM ws_news ";
		$Paginator = pagination($query, 10);
		$query = "SELECT 							
			a.id, 		
			a.page_title_" . $this->lang . " AS page_title,			
			a.title_" . $this->lang . " as title,			
			a.text_" . $this->lang . " as text,
			a.image,
			a.date,
			a.page_title_" . $this->lang . " AS page_title,
			a.meta_d_" . $this->lang . " AS meta_d,
			a.meta_k_" . $this->lang . " AS meta_k
			FROM ws_news as a WHERE a.active='1' and a.id=" . $this->glob['pageData']['elem_id'] . "  ORDER BY id DESC LIMIT " . $Paginator['from'] . ", " . $Paginator['per_page'];
		$blogelement = $this->cdb->getone($query);
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'page_data' => $blogelement]);
	}

	// $$$$$ REFRESH PRODUCTION CARSELECT PRICING START
	// Pricing ownership moved here verbatim from carselect(): timezone lookup, interval math,
	// hoursPercentage, night/rush/distance surcharges and the $_SESSION['cars'] contract.
	// Blank overrides keep legacy behaviour (read the live booking session, persist its prices).
	private function buildCarselectVehicleData(?array $typeReservationOverride = null, ?array $reservationOverride = null, bool $persistSession = true): array
	{
		$typeReservation = $typeReservationOverride ?? ($_SESSION['type_reservation'] ?? '');
		$reservationType = $reservationOverride ?? (isset($_SESSION[$typeReservation]) && is_array($_SESSION[$typeReservation]) ? $_SESSION[$typeReservation] : []);
		if ($typeReservation === '' || empty($reservationType)) {
			return ['cars' => [], 'params' => [], 'type_reservation' => $typeReservation, 'reservation' => $reservationType, 'oneway' => false, 'distancekm' => null, 'intervals' => 0, 'pickupdatetime' => null, 'pickuptimezone' => '']; // $$$$$ Callers own the empty-state response; this helper never fatals.
		}
		$day = date("Y-m-d H:i:00");
		$pickuplat = $reservationType['pickup_lat'] ?? ''; // $$$$$ Read from the resolved reservation payload instead of the session key directly.
		$pickuplng = $reservationType['pickup_lng'] ?? ''; // $$$$$ Read from the resolved reservation payload instead of the session key directly.

		$timezoneurl = "https://maps.googleapis.com/maps/api/timezone/json?location=" . $pickuplat . "," . $pickuplng . "&timestamp=" . strtotime($day) . "&key=" . $GLOBALS['googleapi'];
		$timezone = file_get_contents($timezoneurl);
		$timezone = json_decode($timezone);
		if (isset($timezone) && isset($timezone->timeZoneId)) {
			$pickuptimezone = $timezone->timeZoneId;
		} else {
			$pickuptimezone = $GLOBALS['timezone'];
		}
		if ($persistSession) {
			$_SESSION[$typeReservation]['timezone'] = $pickuptimezone; // $$$$$ Memoised only for a real booking session; staged review renders never write.
		}
		$tz = new DateTimeZone($pickuptimezone);
		$currdatetime = new DateTime($day);
		$currdatetime->setTimeZone($tz);
		$reservation_type = $reservationType; // $$$$$ Same value the legacy line read from the session, now supplied by the resolved payload so staged review renders need no session.
		$date_reservation = conver_format_date_calendar($reservation_type['date']) . ' ' . $reservation_type['hours'] . ':' . $reservation_type['mins'] . ':00';

		$pickupdatetime = new DateTime($date_reservation, new DateTimeZone($pickuptimezone));
		$interval = $pickupdatetime->diff($currdatetime);
		$intervals = ($interval->days * 24) + $interval->h + ($interval->i / 60);


		$params = array();
		$params['type_reservation'] = $typeReservation;
		$params['data_reservation'] = $reservationType;
		$oneway = false;
		if ($params['type_reservation'] != 'one_way') {
			$params['deadline'] = $reservationType['deadline'] ?? '';
		} else {
			$oneway = true;
			$duriKM = $params['data_reservation']['total_distance_km'] . "\n";
			$distancekm1 = str_replace(',', '.', $duriKM) . "\n";
			$distancekm = preg_replace("/[^0-9\.]/", '', $distancekm1) . "\n";
		}
		$hikeofpercent = false;
		$hikekm = 40;
		$hikepercent = 85;
		if ($oneway) {
			$destination_lat = $reservationType['destination_lat'] ?? '';
			$destination_lng = $reservationType['destination_lng'] ?? '';
			// echo $destination_lat.'and'.$destination_lng;
			// 30 percent hike if not in zurich city or >40km
			// $searchablearea = [strtolower('Zürich'),strtolower('Zurich')];


			$distancebetweenpickup = latLongDistance('47.4562085951075', '8.58815841702281', $pickuplat, $pickuplng, 'K');
			if ($distancebetweenpickup > $hikekm) {
				$hikeofpercent = true;
			}
			if ($hikeofpercent) {
				$distancebetweendestination = latLongDistance('47.4562085951075', '8.58815841702281', $destination_lat, $destination_lng, 'K');
				$hikeofpercent = $distancebetweendestination > $hikekm ? true : false;
			}
			// $hikeofpercent=false;	
			// $inpickupcity=false;
			// $indestinationcity=false;
			// if(!empty($_SESSION[$_SESSION['type_reservation']]['cities'])){
			// 	$pickupcity = explode(',', $_SESSION[$_SESSION['type_reservation']]['cities']);
			// 	$pickupcity = array_unique($pickupcity);					
			// 	foreach($pickupcity as $key=>$city){
			// 		if(in_array(strtolower($city),$searchablearea)){
			// 			$inpickupcity = true;
			// 			break;
			// 		}
			// 	}
			// }

			// if(!empty($_SESSION[$_SESSION['type_reservation']]['distinationcities']) || $inpickupcity==false){
			// 	$destinationcity = explode(',', $_SESSION[$_SESSION['type_reservation']]['distinationcities']);
			// 	$destinationcity = array_unique($destinationcity);
			// 	foreach($destinationcity as $key=>$city){
			// 		if(in_array(strtolower($city),$searchablearea)){
			// 			$indestinationcity = true;
			// 			break;
			// 		}
			// 	}
			// }
		} else {
			$distancebetweenpickup = latLongDistance('47.4562085951075', '8.58815841702281', $pickuplat, $pickuplng, 'K');
			if ($distancebetweenpickup > $hikekm) {
				$hikeofpercent = true;
			}
		}

		$query = "SELECT a.image, a.minimum_price, a.category_id, a.class_id, a.capacity, a.luggage , a.title__ AS title , a.text__ AS text , a.id, b.title__ as title_category,c.title__ as title_class FROM ws_cars a left join ws_lists_elements b on a.category_id=b.id left join ws_lists_elements c on a.class_id=c.id  WHERE a.active=1 ORDER BY a.sort DESC";
		$cars = $this->cdb->getall($query);

		foreach ($cars as $key => $car) {

			$params['car_id'] = $car['id'];

			$ArrPrice = calc_price_car($params);
			$minprice = $ArrPrice['price'];
			// echo "base price".$minprice;
			foreach ($GLOBALS['hoursPercentage'] as $hours) {
				if ($intervals > $hours['min'] && $intervals <= $hours['max']) {
					$carprice = $ArrPrice['price'];
					$percentage = $hours['percent'];
					$newpers = ($percentage / 100) * $minprice;
					$minprice = $newpers + $minprice;
				}
			}
			// echo "hour price".$minprice;

			if ($oneway && $distancekm >= 100) {
				$minprice = $ArrPrice['price'];
			}
			// echo "100 km price".$minprice;
			if (night_time($params['data_reservation']['hours'])) {
				$percent = "25"; // Необходимый процент за ночное время 
				$number_percent = $ArrPrice['price'] / 100 * $percent;
				$nightprice = $minprice + $number_percent;
				$minprice = $nightprice;
			}
			// echo "night  price".$minprice;
			$contractDateBegin = new DateTime('2026-01-18');
			$contractDateEnd = new DateTime('2026-01-26');
			if (
				$pickupdatetime->getTimestamp() > $contractDateBegin->getTimestamp() &&
				$pickupdatetime->getTimestamp() < $contractDateEnd->getTimestamp()
			) {

				$percent_rush = "90";
				$number_rush_percent = $minprice / 100 * $percent_rush;
				$rusprice = $minprice + $number_rush_percent;
				$minprice = $rusprice;
			}
			// echo "date  price".$minprice;
			// if(!empty($_SESSION[$_SESSION['type_reservation']]['cities'])){
			// 	// $cities = explode(',', rtrim($_SESSION[$_SESSION['type_reservation']]['cities'],','))
			// 	// if(in_array('Genève', $cities))
			// 	foreach ($GLOBALS['searchcity'] as $searchcitykey => $value) {
			// 		foreach($value['key'] as $city){
			// 			if(strpos(strtolower($_SESSION[$_SESSION['type_reservation']]['cities']), strtolower($city)) !== false){
			// 				$percent = "10"; // Необходимый процент за ночное время 
			// 				$number_percent = $minprice / 100 * $value['percent'];
			// 				$minprice = $minprice + $number_percent;
			// 				break 2;
			// 			}
			// 		}
			// 	}
			// }
			// echo "picup city price".$minprice;
			// if(!empty($_SESSION[$_SESSION['type_reservation']]['distinationcities'])){
			// 	foreach ($GLOBALS['dsearchcity'] as $searchcitykey => $value) {
			// 		foreach($value['key'] as $city){
			// 			if(strpos(strtolower($_SESSION[$_SESSION['type_reservation']]['distinationcities']), strtolower($city)) !== false){
			// 				$percent = "10"; // Необходимый процент за ночное время 
			// 				$number_percent = $minprice / 100 * $value['percent'];
			// 				$minprice = $minprice + $number_percent;
			// 				break 2;
			// 			}
			// 		}
			// 	}				
			// }
			// echo "destination city  price".$minprice;
			//hike of 30% if not with zurich in sorurce or destination
			if ($hikeofpercent) {
				// echo $minprice;

				$number_percent = $minprice / 100 * $hikepercent;
				$minprice = $minprice + $number_percent;
				// echo $minprice;die;
			}

			// echo "final  price".$minprice;
			$cars[$key]['price'] = $minprice;
			if ($persistSession) {
				$_SESSION['cars'][$car['id']] = $cars[$key]['price']; // $$$$$ Booking contract: step 3 reads this map, so a real render must keep populating it.
			}
		}
		return ['cars' => $cars, 'params' => $params, 'type_reservation' => $typeReservation, 'reservation' => $reservationType, 'oneway' => $oneway, 'distancekm' => $distancekm ?? null, 'intervals' => $intervals, 'pickupdatetime' => $pickupdatetime, 'pickuptimezone' => $pickuptimezone]; // $$$$$ One payload for every renderer.
	}
	// $$$$$ REFRESH PRODUCTION CARSELECT PRICING END

	// $$$$$ REFRESH PRODUCTION CARSELECT DATA START
	// The refreshed step 2 reuses the pricing contract above and only resolves presentation values here;
	// templates/carselect.php and templates/partials/bookingheader.php stay untouched as the fallback.
	private function getCarselectRefreshContentDefinition(): array
	{
		$configPath = dirname(__DIR__) . '/config/carselect-refresh-content.php';
		$definition = is_file($configPath) ? require $configPath : ['terms' => []];

		return $this->resolveRefreshContentDefinition($definition);
	}

	// $$$$$ Resolve the active booking session into the refreshed journey strip view model.
	private function getCarselectRefreshJourney(array $payload): array
	{
		$reservation = is_array($payload['reservation'] ?? null) ? $payload['reservation'] : [];
		$typeReservation = (string) ($payload['type_reservation'] ?? '');
		$dateRaw = (string) ($reservation['date'] ?? '');
		$hours = (string) ($reservation['hours'] ?? '');
		$mins = (string) ($reservation['mins'] ?? '');
		$dateLabel = '';
		if ($dateRaw !== '') {
			$dateStamp = strtotime(str_replace('/', '-', $dateRaw)); // $$$$$ Same normalization the legacy bookingheader used.
			$dateLabel = $dateStamp ? date('M d, Y', $dateStamp) : $dateRaw;
		}
		$timeLabel = '';
		if ($hours !== '') {
			$timeStamp = strtotime($hours . ':' . ($mins !== '' ? $mins : '00'));
			$timeLabel = $timeStamp ? date('h:iA', $timeStamp) : trim($hours . ':' . $mins, ':');
		}
		$durationLabel = '';
		if ($typeReservation === 'one_way') {
			$durationParts = [];
			$distance = preg_replace('/[^0-9\.]/', '', str_replace(',', '.', (string) ($reservation['total_distance_km'] ?? '')));
			if (trim((string) $distance) !== '') {
				$durationParts[] = trim((string) $distance) . ' km';
			}
			$durationValue = $this->normalizeFleetText($reservation['total_duration_new'] ?? '');
			if ($durationValue !== '') {
				$durationParts[] = $durationValue;
			}
			$durationLabel = implode(' · ', $durationParts);
		} elseif (!empty($reservation['deadline'])) {
			$durationLabel = (string) $reservation['deadline'] . ' h';
		}

		return [
			'type' => $typeReservation,
			'pickup' => trim((string) ($reservation['pickup'] ?? '')),
			'destination' => $typeReservation === 'one_way' ? trim((string) ($reservation['destination'] ?? '')) : '', // $$$$$ Hourly hire has no drop-off address.
			'date_label' => $dateLabel,
			'time_label' => $timeLabel,
			'duration_label' => $durationLabel,
		];
	}

	// $$$$$ Map priced ws_cars rows into the tile view model. Prices arrive already computed by
	// buildCarselectVehicleData(), so nothing here recalculates a fare.
	private function getCarselectRefreshVehicles(array $cars, array $content): array
	{
		$featureMap = is_array($content['vehicle_features'] ?? null) ? $content['vehicle_features'] : [];
		$badgeMap = is_array($content['vehicle_badges'] ?? null) ? $content['vehicle_badges'] : [];
		$currency = trim((string) ($_SESSION['currency'] ?? ''));
		if ($currency === '') {
			$currency = 'CHF'; // $$$$$ Staged review renders have no session currency; a real booking always does.
		}
		$vehicles = [];
		foreach ($cars as $car) {
			$className = $this->normalizeFleetText($car['title_class'] ?? '');
			$vehicleName = $this->normalizeFleetText($car['title'] ?? '');
			$classKey = $this->normalizeFleetClassKey($className);
			// $$$$$ ws_cars class labels are admin editable, so the category name is the second lookup key.
			$categoryKey = $this->normalizeFleetClassKey($car['title_category'] ?? '');
			$features = [];
			foreach ((array) ($featureMap[$classKey] ?? ($featureMap[$categoryKey] ?? ($featureMap['default'] ?? []))) as $featureKey) { // $$$$$ Class label first, then the category it belongs to.
				$featureValue = $this->normalizeFleetText($content['terms'][$featureKey]['value'] ?? '');
				if ($featureValue !== '') {
					$features[] = $featureValue;
				}
			}
			$badge = [];
			$badgeRule = is_array($badgeMap[$classKey] ?? null) ? $badgeMap[$classKey] : ($badgeMap[$categoryKey] ?? []); // $$$$$ Renamed classes keep their badge through the category fallback.
			if (!empty($badgeRule['term'])) {
				$badgeValue = $this->normalizeFleetText($content['terms'][$badgeRule['term']]['value'] ?? '');
				if ($badgeValue !== '') {
					$badge = ['label' => $badgeValue, 'icon' => (string) ($badgeRule['icon'] ?? 'star')];
				}
			}
			$price = isset($car['price']) ? price_format($car['price']) : '';
			$vehicles[] = [
				'id' => (int) ($car['id'] ?? 0),
				'class_name' => $className,
				'vehicle_name' => $vehicleName,
				'category_name' => $this->normalizeFleetText($car['title_category'] ?? ''),
				'image_url' => !empty($car['image']) ? $GLOBALS['carurl'] . $car['image'] : $GLOBALS['weburl'] . 'images/grandlane-image-placeholder.svg',
				'capacity' => (int) ($car['capacity'] ?? 0),
				'luggage' => (int) ($car['luggage'] ?? 0), // $$$$$ Luggage stays numeric for the booking form contract.
				'price_display' => trim((string) $price . ' ' . $currency),
				'text_html' => (string) ($car['text'] ?? ''), // $$$$$ Raw output, identical policy to templates/carselect.php line 40.
				'features' => $features,
				'badge' => $badge,
			];
		}

		return $vehicles;
	}

	// $$$$$ Assemble the refreshed step-2 payload. Overrides let the staged review route render a
	// demo journey without writing a real booking session (persistSession false).
	private function getCarselectRefreshData(?array $typeReservationOverride = null, ?array $reservationOverride = null, bool $persistSession = true, bool $staged = false): array
	{
		$payload = $this->buildCarselectVehicleData($typeReservationOverride, $reservationOverride, $persistSession);
		$cars = is_array($payload['cars'] ?? null) ? $payload['cars'] : [];
		if (empty($cars) && empty($payload['reservation'])) {
			return []; // $$$$$ No booking session and no staged payload: the caller keeps the legacy response.
		}
		$content = $this->getCarselectRefreshContentDefinition();
		$vehicles = $this->getCarselectRefreshVehicles($cars, $content);
		$page = $this->cdb->getone("SELECT id, title__ AS title, page_title__ AS page_title, meta_d__ AS meta_d, meta_k__ AS meta_k, text__ AS text FROM ws_pages WHERE name='carselect' LIMIT 1");
		if (empty($page)) {
			$page = ['id' => 0, 'title' => 'Select your vehicle']; // $$$$$ Keep step 2 renderable when an older database has no page row.
		}
		$selectedId = $persistSession ? (int) ($_SESSION['select_car'] ?? 0) : 0; // $$$$$ Only a real booking session can carry a selection.
		if ($selectedId <= 0 && !empty($vehicles)) {
			$selectedId = (int) ($vehicles[0]['id'] ?? 0); // $$$$$ Default selection: step 2 opens with the first listed cabin already active, matching ORDER BY a.sort DESC.
		}
		$selectedClass = '';
		$selectedPrice = '';
		$passengers = 1; // $$$$$ Step 1 never collects a party size, so the rail keeps the booking default instead of the cabin capacity.
		if ($selectedId > 0) {
			foreach ($vehicles as $vehicle) {
				if ((int) $vehicle['id'] === $selectedId) {
					$selectedClass = (string) $vehicle['class_name'];
					$selectedPrice = (string) $vehicle['price_display'];
					break;
				}
			}
		}

		return [
			'carselectPage' => $page,
			'carselectContent' => $content,
			'carselectVehicles' => $vehicles,
			'carselectJourney' => $this->getCarselectRefreshJourney($payload),
			'carselectRail' => [
				'selected_id' => $selectedId,
				'selected_class' => $selectedClass,
				'selected_price' => $selectedPrice,
				'passengers' => $passengers,
			],
			'carselectSeo' => $this->getCarselectRefreshSeoData($page, $vehicles, $content, $staged),
			'carselectIsDemo' => $staged,
		];
	}

	// $$$$$ Build step-2 metadata and hreflang URLs from the localized ws_pages record.
	private function getCarselectRefreshSeoData(array $page, array $vehicles, array $content, bool $staged = false): array
	{
		$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
		$pageId = (int) ($page['id'] ?? 0);
		$productionPaths = $pageId > 0 ? $this->glob['CCpu']->getURLs($pageId, 0) : [];
		$currentProductionPath = (string) ($productionPaths[$this->lang] ?? ($this->glob['defaultLinks']['carselect'] ?? ''));
		if ($currentProductionPath === '') {
			$currentProductionPath = $this->lang === $this->glob['CCpu']->mainLang ? '/select-car/' : '/' . rawurlencode($this->lang) . '/select-car/'; // $$$$$ Keep canonical output on a production path when no page row or URL map entry exists.
		}
		$productionPaths[$this->lang] = $currentProductionPath;
		$alternates = [];
		foreach (($this->glob['CCpu']->langkeys ?? []) as $languageCode) {
			if (!empty($productionPaths[$languageCode])) {
				$alternates[$languageCode] = $baseUrl . '/' . ltrim((string) $productionPaths[$languageCode], '/');
			}
		}
		$description = $this->normalizeFleetText($page['meta_d'] ?? '');
		if ($description === '') {
			$description = $this->normalizeFleetText($page['text'] ?? '');
		}
		if ($description === '') {
			$description = $this->normalizeFleetText($content['terms']['subheading']['value'] ?? '');
		}
		if (function_exists('mb_strlen') && mb_strlen($description, 'UTF-8') > 160) {
			$description = rtrim(mb_substr($description, 0, 157, 'UTF-8')) . '...';
		} elseif (strlen($description) > 160) {
			$description = rtrim(substr($description, 0, 157)) . '...';
		}
		$image = (string) (($vehicles[0]['image_url'] ?? '') ?: ($GLOBALS['logoimage'] ?? ''));
		$mainLanguage = (string) ($this->glob['CCpu']->mainLang ?? 'en');
		$currentLanguage = (string) ($this->lang ?: $mainLanguage);
		$ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'it' => 'it_IT', 'es' => 'es_ES', 'ru' => 'ru_RU'];
		$pageName = $this->normalizeFleetText(($page['title'] ?? '') ?: 'Select your vehicle');

		return [
			'title' => $this->normalizeFleetText($page['page_title'] ?? '') ?: $pageName . ' | Grandlane Transfer',
			'description' => $description,
			'keywords' => $this->normalizeFleetText($page['meta_k'] ?? ''),
			'robots' => $staged ? 'noindex, follow' : $this->refreshRobotsDirective(), // $$$$$ The staged review route stays noindex while /select-car/ keeps the flag-driven directive.
			'canonical' => $baseUrl . '/' . ltrim($currentProductionPath, '/'),
			'alternates' => $alternates,
			'x_default' => (string) ($alternates[$mainLanguage] ?? ''),
			'language' => $currentLanguage,
			'og_locale' => $ogLocales[$currentLanguage] ?? str_replace('-', '_', $currentLanguage),
			'og_type' => 'website',
			'image' => $image,
			'image_alt' => $pageName,
			'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
			'home_url' => $baseUrl . '/' . ltrim((string) ($this->glob['defaultLinks']['home'] ?? '/'), '/'),
			'page_name' => $pageName,
			'vehicles_count' => count($vehicles),
		];
	}

	private function renderProductionCarselectRefresh(): string
	{
		$data = $this->getCarselectRefreshData();
		if (empty($data)) {
			return $this->refreshNotFound();
		}
		$GLOBALS['grandlaneRefreshHandledTemplates']['carselect'] = true; // $$$$$ index.php must not layer the legacy blue shell over this markup.

		return $this->glob['templates']->render('carselect-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}

	// $$$$$ Staged review payload: a demo journey in the same shape the booking flow writes, so the
	// refreshed step 2 can be reviewed without a real $_SESSION.
	private function getCarselectRefreshDemoReservation(string $typeReservation): array
	{
		$demoDate = date('d/m/Y', strtotime('+2 days'));
		if ($typeReservation === 'hourly') {
			return [
				'pickup' => 'Zurich Airport (ZRH)',
				'pickup_lat' => '47.4581',
				'pickup_lng' => '8.5555',
				'date' => $demoDate,
				'hours' => '13',
				'mins' => '50',
				'deadline' => 3,
				'timezone' => $GLOBALS['timezone'] ?? 'Europe/Zurich',
			];
		}

		return [
			'pickup' => 'Zurich Airport (ZRH)',
			'pickup_lat' => '47.4581',
			'pickup_lng' => '8.5555',
			'destination' => 'Marriott Hotel Zürich',
			'destination_lat' => '47.3665',
			'destination_lng' => '8.5390',
			'date' => $demoDate,
			'hours' => '13',
			'mins' => '50',
			'total_distance_km' => '12.4',
			'total_duration_new' => '25 min',
			'timezone' => $GLOBALS['timezone'] ?? 'Europe/Zurich',
		];
	}

	public function carselectrefreshtest()
	{
		// $$$$$ Staged step-2 review route: live production links, noindex robots and a demo journey only.
		$GLOBALS['grandlaneRefreshProductionMode'] = true; // $$$$$ Keeps header, footer and navigation on the live localized routes while reviewing.
		$typeReservation = (($_GET['mode'] ?? '') === 'hourly') ? 'hourly' : 'one_way';
		$data = $this->getCarselectRefreshData($typeReservation, $this->getCarselectRefreshDemoReservation($typeReservation), false, true);
		if (empty($data)) {
			return $this->refreshNotFound();
		}
		$GLOBALS['grandlaneRefreshHandledTemplates']['carselect'] = true;

		return $this->glob['templates']->render('carselect-refresh-test', array_merge([
			'link' => $this->glob['defaultLinks'],
		], $data));
	}
	// $$$$$ REFRESH PRODUCTION CARSELECT DATA END

	public function carselect()
	{
		if (!isset($_SESSION['type_reservation'])) {
			header('location:' . $this->glob['defaultLinks']["home"]);
		}
		// $$$$$ REFRESH PRODUCTION CARSELECT ROUTE START
		// Production /select-car/ renders the refreshed step 2 when the feature flag and the template
		// allow-list agree; the legacy body below stays the untouched fallback for rollback.
		if ($this->refreshProductionMode) {
			return $this->renderProductionCarselectRefresh();
		}
		// $$$$$ REFRESH PRODUCTION CARSELECT ROUTE END

		// $$$$$ REFRESH PRODUCTION CARSELECT PRICING START
		// The timezone, interval, surcharge and price computation that used to sit inline here now
		// lives in buildCarselectVehicleData() so the legacy renderer, the production refresh
		// renderer and the staged review route always share one pricing implementation.
		$carselectPayload = $this->buildCarselectVehicleData();
		$cars = $carselectPayload['cars'];
		// $$$$$ REFRESH PRODUCTION CARSELECT PRICING END
		// print_r($_SESSION);
		// print_r($cars);die;
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'cars' => $cars]);
	}

	public function payment()
	{
		if (!isset($_SESSION['select_car'])) {
			header('location:' . $this->glob['defaultLinks']["carselect"]);
		} elseif (!(isset($_SESSION['reservation_data']))) {
			header('location:' . $this->glob['defaultLinks']["home"]);
		}
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function myride()
	{
		if ($_SESSION['user']['type'] == 'client') {
			$query = "SELECT id FROM ws_reservation WHERE client_id = '" . $_SESSION['user']['id'] . "' ";
			$Paginator = pagination($query, 6);
			$ridesquery = "SELECT * FROM ws_reservation WHERE client_id = '" . $_SESSION['user']['id'] . "' ORDER BY date DESC 
			LIMIT " . $Paginator['from'] . ", " . $Paginator['per_page'];
		} else {
			$query = "SELECT id FROM ws_reservation WHERE driver_id = '" . $_SESSION['user']['id'] . "' ";
			$ridesquery = "SELECT * FROM ws_reservation WHERE driver_id = '" . $_SESSION['user']['id'] . "' ORDER BY date DESC 
			LIMIT " . $Paginator['from'] . ", " . $Paginator['per_page'];
		}
		// print_r($_SESSION['user']);die;

		$Elems = $this->cdb->getall($ridesquery);
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'Paginator' => $Paginator, 'rides' => $Elems]);
	}

	public function ridedetail()
	{
		$id = (int) $_GET['id'];
		$client_id = $_SESSION['user']['id'];
		$Elem = $this->cdb->getone("SELECT r.*,c.title_" . $this->lang . " AS title,c.class_id,w.title_" . $this->lang . " AS w_title FROM ws_reservation r left join ws_cars c on c.id=r.car_id left join ws_lists_elements w on w.id=c.class_id WHERE r.id = '" . $id . "' AND ( r.client_id = '" . $client_id . "' OR r.driver_id = '" . $client_id . "' ) LIMIT 1");
		if (!$Elem) {
			header("Location: " . $this->glob['defaultLinks']['myride']);
		}
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks'], 'Elem' => $Elem]);
	}

	public function driverregister()
	{
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}

	public function ajax()
	{
		if (!isset($_POST) || empty($_POST) || !isset($_POST['task'])) {
			exit;
		}
		$ar_clean = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
		// Change Currency
		if ($ar_clean['task'] === 'changeCurrency') {
			$currency = $ar_clean['currency'];
			$_SESSION['currency'] = $currency;
			exit(json_encode(array('type' => 'ok')));
		}

		// save session data
		if ($ar_clean['task'] === 'saveDataForm') {
			$type = mb_substr($ar_clean['type'], 0, 500);
			$field = mb_substr($ar_clean['field'], 0, 500);
			$val = mb_substr($ar_clean['val'], 0, 500);
			$_SESSION[$type][$field] = $val;
			exit(json_encode(array('type' => 'ok')));
		}

		// continue as guest $$$$$ 
		if ($ar_clean['task'] === 'guestUserHandler') {
			if ($GLOBALS['loginAllow'] == false && isset($_SESSION['select_car'])) {
				$_SESSION['reservation_data']['guest_checkout'] = 1;
				exit(json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS'], 'link' => $this->glob['defaultLinks']['signin'])));
			}
			exit(json_encode(array('type' => 'error', 'text' => 'Guest checkout not permitted.')));
		}

		//login user
		if ($ar_clean['task'] === 'authUser') {
			$captcha = $ar_clean['captcha'];
			if ($_SESSION['captcha'] != $captcha) {
				exit(json_encode(array('type' => 'error', 'text' => 'Invalid Captcha.')));
			}
			$type = $ar_clean['type'];
			$email = $ar_clean['email'];
			$password = $ar_clean['password'];
			$password = hash('sha512', hash('sha512', $password . $GLOBALS['security_salt']));
			$q = "SELECT * FROM ws_clients WHERE email = '" . $ar_clean['email'] . "' AND type = '" . $type . "' LIMIT 1";

			$checkEmail = $this->cdb->getone($q);
			if ($checkEmail) {
				if ($checkEmail['password'] == $password) {
					$_SESSION['user'] = $checkEmail;
					exit(json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS_AUTH'], 'link' => $this->glob['defaultLinks']['myride'])));
				} else {
					exit(json_encode(array('type' => 'error', 'text' => 'Password is Wrong.')));
				}
			} else {
				exit(json_encode(array('type' => 'error', 'text' => 'Email Does Not Exist.')));
			}
		}

		// forget password
		if ($ar_clean['task'] === 'restorePass') {
			$captcha = $ar_clean['captcha'];
			if ($_SESSION['captcha'] != $captcha) {
				exit(json_encode(array('type' => 'error', 'text' => 'Invalid Captcha.')));
			}
			$email = trim($ar_clean['email']);
			$query = mysqli_query($this->db, " SELECT `id` , `email`,`first_name`,`last_name` FROM `ws_clients` WHERE `email` = '" . $email . "' LIMIT 1 ");
			if (mysqli_num_rows($query) == 0) {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_NOT_USER'])));
			}
			$profileInfo = mysqli_fetch_array($query);
			$newPassword = uniqid();
			$profileInfo['password'] = $newPassword;
			include_once($_SERVER['DOCUMENT_ROOT'] . "/lib/sendmail.php");
			$newmailforget = forgetpasswordemail($profileInfo);
			if ($newmailforget) {
				$newPassword = hash('sha512', hash('sha512', $newPassword . $GLOBALS['security_salt']));
				$this->cdb->q("UPDATE ws_clients SET password = '" . $newPassword . "' WHERE id = '" . $profileInfo['id'] . "'");
				exit(json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_NEW_PASSWORD_SEND_TO_EMAIL'])));
			} else {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_NO_SEND_EMAIL'])));
			}
		}

		//signup user
		if ($ar_clean['task'] === 'saveUserData') {
			$captcha = $ar_clean['captcha'];
			if ($_SESSION['captcha'] != $captcha) {
				exit(json_encode(array('type' => 'error', 'text' => 'Invalid Captcha.')));
			}
			$checkEmail = $this->cdb->getid("SELECT id FROM ws_clients WHERE email = '" . $ar_clean['email'] . "' ");
			if (!$checkEmail) {
				$email = $ar_clean['email'];
				$password = $ar_clean['password'];
				$ArrTitle = $ArrVal = array();

				$ArrTitle = [
					" first_name ",
					" last_name ",
					" email ",
					" phone ",
					" street ",
					" zip ",
					" city ",
					" country ",
					" password ",
					" last_auth ",
					" mobile_phone ",
					" solutation ",
					" currency "
				];

				$ArrVal = [
					" '" . (($ar_clean['first_name']) ?? '') . "' ",
					" '" . (($ar_clean['last_name']) ?? '') . "' ",
					" '" . (($ar_clean['email']) ?? '') . "' ",
					" '" . (($ar_clean['phone']) ?? '') . "' ",
					" '" . (($ar_clean['street']) ?? '') . "' ",
					" '" . (($ar_clean['zip']) ?? '') . "' ",
					" '" . (($ar_clean['city']) ?? '') . "' ",
					" '" . (($ar_clean['country']) ?? '') . "' ",
					" '" . hash('sha512', hash('sha512', $ar_clean['password'] . $GLOBALS['security_salt'])) . "' ",
					" NOW() ",
					" '" . (($ar_clean['mobile']) ?? '') . "' ",
					" '" . (($ar_clean['gender']) ?? '') . "' ",
					" '" . (($ar_clean['currency']) ?? '') . "' "
				];
				$id = $this->cdb->add("INSERT INTO ws_clients (" . implode(',', $ArrTitle) . ") VALUES (" . implode(',', $ArrVal) . ")");
				if ($id) {
					send_email_new_client_admin($id);
					send_email_new_client($id, $ar_clean['password']);
					$q = "SELECT * FROM ws_clients WHERE id=" . $id . " LIMIT 1";
					$checkEmail = $this->cdb->getone($q);
					if ($checkEmail) {
						$_SESSION['user'] = $checkEmail;
					}
				} else {
					exit(json_encode(array('type' => 'error', 'text' => "Not able to create new user.")));
				}


				echo json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS_REGISTR'], 'link' => $this->glob['defaultLinks']['signin']));
			} else {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_EMAIL_EXIST'])));
			}
		}


		// one way form
		if ($ar_clean['task'] === 'type_reservation') {
			$pickup = $ar_clean['one_pick'];
			$destination = $ar_clean['one_des'];

			$_SESSION['type_reservation'] = 'one_way';
			$_SESSION["pickup"] = $pickup;
			if (strpos($GLOBALS['searchLocation'], $pickup) === false) {
				exit(json_encode(array('type' => 'error', 'text' => 'Service is not available for these locations')));
			}

			if (strpos($GLOBALS['searchLocation'], $destination) === false) {
				exit(json_encode(array('type' => 'error', 'text' => 'Service is not available for these locations')));
			}

			$access_time_reservation = access_time_reservation_car();

			if (!$access_time_reservation) {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_MOZHER_ZERUROVAT_ONLY_FOR_12H'])));
			}
			exit(json_encode(array('type' => 'ok')));

		}

		// hourly form
		if ($ar_clean['task'] === 'type_reservation_hourly') {
			$_SESSION['type_reservation'] = $ar_clean['type'];
			$pickup = $ar_clean['pick_hour'];
			$_SESSION["pickup"] = $pickup;
			if (strpos($GLOBALS['searchLocation'], $pickup) === false) {
				exit(json_encode(array('type' => 'error', 'text' => 'Service is not available for these locations')));
			}
			$access_time_reservation = access_time_reservation_car();
			if (!$access_time_reservation) {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_MOZHER_ZERUROVAT_ONLY_FOR_12H'])));
			}
			exit(json_encode(array('type' => 'ok')));
		}

		//Booking Select Car
		if ($ar_clean['task'] === 'select_car') {
			$car_id = (int) $ar_clean['id'];
			if ($car_id == 0) {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_ERROR_DATA'])));
			}
			// $access_reservation = get_access_reservation_car( $car_id );
			// if( !$access_reservation ) {
			// 	exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_CAR_ALREADY_BOOKED'] ) ) );
			// }

			$_SESSION['select_car'] = $car_id;
			$_SESSION['totalmoney'] = $_SESSION['cars'][$car_id];
			// unset($_SESSION['cars']);
			echo json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS'], 'link' => $this->glob['defaultLinks']['signin']));
		}

		//Booking Additinal fields for reservation
		if ($ar_clean['task'] === 'Bookingsignup') {

			foreach ($ar_clean as $key => $value) {
				if ($key == 'promocode') {
					$getCode = $this->cdb->getone("SELECT * FROM ws_promocode WHERE active=1 AND code='$value'");
					if ($getCode) {
						if ($getCode['type'] == 'multiply' && $getCode['used'] >= $getCode['qty']) {
							continue;
						} elseif ($getCode['type'] == 'single' && $getCode['used'] > 0) {
							continue;
						} else {
							$_SESSION['reservation_data'][$key] = $value;
						}
					}
				} else {
					$_SESSION['reservation_data'][$key] = $value;
				}
			}
			echo json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS'], 'link' => $this->glob['defaultLinks']['payment']));
		}


		// My ride cancelled
		if ($ar_clean['task'] === 'cancel_reservation') {
			$id = (int) $ar_clean['id'];
			$Elem = $this->cdb->getone("SELECT id FROM ws_reservation WHERE client_id = '" . $_SESSION['user']['id'] . "' AND id = '" . $id . "' LIMIT 1");
			if (!$Elem) {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_ERROR_DATA'])));
			}
			if (access_cancel_reservation($Elem['id'])) {
				$this->cdb->q("UPDATE ws_reservation SET status = 'canceled',is_active='N' WHERE id = '" . $id . "' ");
				$this->cdb->q("INSERT INTO ws_a_test ( date , text ) VALUES ( NOW() , 'canceled reservation - " . $id . " , user_id - " . $_SESSION['user']['id'] . " ' )");
				$newmail = send_email_cancle($id);
				$newmail1 = send_email_admincancle($id);
				exit(json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS'])));
			} else {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_ERROR_ACCESS'])));
			}
		}

		// contact enquiry
		if ($ar_clean['task'] === 'contact') {

			// Validate reCAPTCHA
			// $recaptcha_secret = '6LczFKwpAAAAACwWIqPzXoGpnJUK_tUMGLM11adK';
			// $recaptcha_response = $_POST['g-recaptcha-response'];

			// $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response");
			// $response_data = json_decode($response);

			// if (!$response_data->success) {
			//     // reCAPTCHA validation successful
			//     // Process the form submission
			//     exit ( json_encode( array( 'type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_ERROR_ACCESS'] ) ) );
			// } 

			$name = $ar_clean['name'];
			$service = $ar_clean['service'];
			$phone = $ar_clean['phone'];
			$captcha = $ar_clean['captcha'];
			if ($_SESSION['captcha'] != $captcha) {
				exit(json_encode(array('type' => 'error', 'text' => 'Invalid Captcha.')));
			}
			include_once($_SERVER['DOCUMENT_ROOT'] . "/lib/sendmail.php");
			// $newmailadmin = admin_contact_mail($name,$service,$phone); 
			$newmailadmin1 = admin_contact_mail($name, $service, $phone);
			$id = $this->cdb->add("INSERT INTO enquiry (name,service,phone) VALUES ('$name','$service','$phone')");
			echo json_encode(array('type' => 'ok', 'text' => 'Thank You For Contacting Us'));
		}

		// contact enquiry
		if ($ar_clean['task'] === 'contact-us') {
			$name = $ar_clean['name'];
			$email = $ar_clean['email'];
			$phone = $ar_clean['phone'];
			$message = $ar_clean['message'];
			$captcha = $ar_clean['captcha'];
			if ($_SESSION['captcha'] != $captcha) {
				exit(json_encode(array('type' => 'error', 'text' => 'Invalid Captcha.')));
			}
			include_once($_SERVER['DOCUMENT_ROOT'] . "/lib/sendmail.php");
			// $newmailadmin = admin_contact_mail($name,$service,$phone); 
			$newmailadmin1 = admin_contact_us_mail($name, $email, $phone, $message);

			// ehco $query; die;
			$id = $this->cdb->add("INSERT INTO enquiry (name,email,phone,message) VALUES ('" . $name . "','" . $email . "','" . $phone . "','" . $message . "')");
			echo json_encode(array('type' => 'ok', 'text' => 'Thank You For Contacting Us'));
		}

		//patner registration
		if ($ar_clean['task'] === 'regUser') {
			$captcha = $ar_clean['captcha'];
			if ($_SESSION['captcha'] != $captcha) {
				exit(json_encode(array('type' => 'error', 'text' => 'Invalid Captcha.')));
			}
			unset($ar_clean['task']);
			$email = $ar_clean['email'];
			$password = $ar_clean['password'];
			$type = $ar_clean['type'];
			$fname = $ar_clean['first_name'];
			$lname = $ar_clean['last_name'];
			$phone = $ar_clean['phone'];

			foreach ($ar_clean as $key => $value) {
				if ($value === '') {
					unset($ar_clean[$key]);
				} elseif ($key != 'password') {
					$ar_clean[$key] = '\'' . $ar_clean[$key] . '\'';
				}
			}
			$checkEmail = $this->cdb->getid("SELECT id FROM ws_clients WHERE email = " . $ar_clean['email']);
			if (!$checkEmail) {
				$ar_clean['password'] = '\'' . hash('sha512', hash('sha512', $ar_clean['password'] . $GLOBALS['security_salt'])) . '\'';
				$ar_clean['last_auth'] = 'NOW()';
				$keys = array_keys($ar_clean);
				// echo "INSERT INTO ws_clients (" . implode(',', $keys) . ") VALUES (" . implode(',', $ar_clean) . ")";die;
				$id = $this->cdb->add("INSERT INTO ws_clients (" . implode(',', $keys) . ") VALUES (" . implode(',', $ar_clean) . ")");
				$_SESSION['registration_type'] = $type;
				if ($type == 'driver') {
					$files = array('image/jpeg', 'image/jpg', 'image/png', 'application/pdf');
					foreach ($_FILES as $key => $file) {
						if (in_array($file['type'], $files)) {
							$fileName = file_name(10, $file['name']);
							move_uploaded_file($file['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . '/upload/users/' . $key . '/' . $fileName); /* $key - название папки */
							$imageArray[$key] = $fileName;
						}
					}
					$attachemtents = $imageArray;
					$imageArray['client_id'] = $id;
					foreach ($imageArray as $key => $value)
						if ($value === '')
							unset($imageArray[$key]);
						else
							$imageArray[$key] = '\'' . $imageArray[$key] . '\'';
					$this->cdb->add("INSERT INTO ws_clients_images (" . implode(',', array_keys($imageArray)) . ") VALUES (" . implode(',', $imageArray) . ")");
					send_email_driver_reg($id, $password, $attachemtents);

				}
				echo json_encode(array('type' => 'ok', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_SUCCESS_REGISTER'], 'link' => $this->glob['defaultLinks']['signin']));
			} else {
				exit(json_encode(array('type' => 'error', 'text' => $GLOBALS['ar_define_langterms']['MSG_ALL_EMAIL_EXIST'])));
			}
			$ar_clean['task'] = 'regUser';
		}

		// change currency
		if ($ar_clean['task'] === 'changeCurrency') {
			$currency = $ar_clean['currency'];
			$_SESSION['currency'] = $currency;
			exit(json_encode(array('type' => 'ok')));
		}

		if ($ar_clean['task'] === 'checkPromocode') {
			$code = mb_strtolower($ar_clean['code']);
			$getCode = $this->cdb->getone("SELECT * FROM ws_promocode WHERE active=1 AND code='$code'");
			// $getcde = $this->cdb->getone("SELECT * FROM ws_reservation WHERE promocode='$code'");
			// if($getcde!=''){			
			//   exit('This promocode is already applied');  
			// }

			if (isset($getCode)) {
				if ($getCode['type'] == 'multiply' && $getCode['used'] >= $getCode['qty']) {
					exit('This promocode doesnt exists');
				} elseif ($getCode['type'] == 'single' && $getCode['used'] > 0) {
					exit('This promocode doesnt exists');
				} else {
					exit('Promo code applied successfully You will get ' . $getCode['percents'] . '% off from this promo code');
				}
			} else {
				exit('This promocode doesnt exists');
			}
			exit();
		}
		return $this->glob['templates']->render($this->glob['pageData']['template'], ['link' => $this->glob['defaultLinks']]);
	}
}
