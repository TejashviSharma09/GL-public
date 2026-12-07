<?php		
	include 'vendor/autoload.php';
	$templates = new League\Plates\Engine('templates');
	include($_SERVER['DOCUMENT_ROOT']."/ws/include.php");
	require_once __DIR__ . '/config/refresh.php'; // $$$$$ Load the single production refresh feature flag.
	$writelink= ['airport'=>24,'intercity'=>39,'city'=>23,'service'=>32];
	
	
	// $$$$$
	$requestPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
	// $$$$$ The standalone refresh route is not stored in ws_cpu, so resolve its optional
	// language prefix here instead of forcing every request back to the main language.
	$requestParts = $requestPath === '' ? [] : explode('/', $requestPath);
	$refreshRouteNames = ['home-figma-test', 'home-figma-test.php'];
	$airportRefreshRouteNames = ['airport-refresh-test', 'airport-refresh-test.php']; // $$$$$ Airport refresh test route stays outside ws_cpu during staged rollout.
	$serviceRefreshRouteNames = ['services-refresh-test', 'services-refresh-test.php']; // $$$$$ Service refresh stays isolated from production ws_cpu routes during verification.
	$destinationsRefreshRouteNames = ['destinations-refresh-test', 'destinations-refresh-test.php']; // $$$$$ Destinations directory staging routes remain isolated from the live ws_cpu page.
	$citiesRefreshRouteNames = ['cities-refresh-test', 'cities-refresh-test.php']; // $$$$$ City listing staging aliases remain outside the production morecity ws_cpu route.
	$cityRefreshRouteNames = ['city-refresh-test', 'city-refresh-test.php']; // $$$$$ City detail staging aliases resolve page-ID-23 slugs without changing production routes.
	$intercityRefreshRouteNames = ['intercity-refresh-test', 'intercity-refresh-test.php']; // $$$$$ Intercity detail staging aliases resolve page-ID-39 slugs without changing production routes.
	$fleetRefreshRouteNames = ['fleet-refresh-test', 'fleet-refresh-test.php']; // $$$$$ Fleet staging namespace stays outside ws_cpu until the live fleet route cutover.
	$carselectRefreshRouteNames = ['carselect-refresh-test', 'carselect-refresh-test.php']; // $$$$$ Booking step-2 staging namespace stays outside ws_cpu until the live carselect route cutover.
	$refreshRouteRequested = count($requestParts) === 1 && in_array($requestParts[0], $refreshRouteNames, true);
	$airportRefreshRouteRequested = count($requestParts) >= 1 && in_array($requestParts[0], $airportRefreshRouteNames, true) && count($requestParts) <= 2;
	$serviceRefreshRouteRequested = count($requestParts) >= 1 && in_array($requestParts[0], $serviceRefreshRouteNames, true) && count($requestParts) <= 2; // $$$$$ Accept the main-language named service staging route.
	$destinationsRefreshRouteRequested = in_array($requestParts[0] ?? '', $destinationsRefreshRouteNames, true); // $$$$$ Capture the complete main-language namespace so stray segments receive the staged 404.
	$destinationsRefreshInvalidPath = $destinationsRefreshRouteRequested && count($requestParts) !== 1; // $$$$$ Only the directory root is a valid main-language path.
	// $$$$$ Capture each complete city staging namespace so unsupported languages and extra segments receive dedicated staged 404 responses.
	$citiesRefreshRouteRequested = in_array($requestParts[0] ?? '', $citiesRefreshRouteNames, true) || in_array($requestParts[1] ?? '', $citiesRefreshRouteNames, true);
	$citiesRefreshLanguageValid = in_array($requestParts[0] ?? '', $CCpu->langkeys, true);
	$citiesRefreshLocalized = in_array($requestParts[1] ?? '', $citiesRefreshRouteNames, true);
	$citiesRefreshInvalidPath = $citiesRefreshRouteRequested && ($citiesRefreshLocalized ? (!$citiesRefreshLanguageValid || count($requestParts) !== 2) : count($requestParts) !== 1);
	$citiesRefreshLang = $citiesRefreshLocalized && $citiesRefreshLanguageValid ? $requestParts[0] : $CCpu->mainLang;
	$cityRefreshRouteRequested = in_array($requestParts[0] ?? '', $cityRefreshRouteNames, true) || in_array($requestParts[1] ?? '', $cityRefreshRouteNames, true);
	$cityRefreshLanguageValid = in_array($requestParts[0] ?? '', $CCpu->langkeys, true);
	$cityRefreshLocalized = in_array($requestParts[1] ?? '', $cityRefreshRouteNames, true);
	$cityRefreshExpectedParts = $cityRefreshLocalized ? 3 : 2;
	$cityRefreshInvalidPath = $cityRefreshRouteRequested && ($cityRefreshLocalized ? !$cityRefreshLanguageValid : false);
	$cityRefreshInvalidPath = $cityRefreshInvalidPath || ($cityRefreshRouteRequested && count($requestParts) !== $cityRefreshExpectedParts);
	$cityRefreshLang = $cityRefreshLocalized && $cityRefreshLanguageValid ? $requestParts[0] : $CCpu->mainLang;
	// $$$$$ Capture the complete intercity staging namespace so invalid languages, missing identifiers, and extra segments receive the isolated 404.
	$intercityRefreshRouteRequested = in_array($requestParts[0] ?? '', $intercityRefreshRouteNames, true) || in_array($requestParts[1] ?? '', $intercityRefreshRouteNames, true);
	$intercityRefreshLanguageValid = in_array($requestParts[0] ?? '', $CCpu->langkeys, true);
	$intercityRefreshLocalized = in_array($requestParts[1] ?? '', $intercityRefreshRouteNames, true);
	$intercityRefreshExpectedParts = $intercityRefreshLocalized ? 3 : 2;
	$intercityRefreshInvalidPath = $intercityRefreshRouteRequested && ($intercityRefreshLocalized ? !$intercityRefreshLanguageValid : false);
	$intercityRefreshInvalidPath = $intercityRefreshInvalidPath || ($intercityRefreshRouteRequested && count($requestParts) !== $intercityRefreshExpectedParts);
	$intercityRefreshLang = $intercityRefreshLocalized && $intercityRefreshLanguageValid ? $requestParts[0] : $CCpu->mainLang;
	// $$$$$ Capture the complete fleet staging namespace so invalid languages and extra segments receive the isolated 404.
	$fleetRefreshRouteRequested = in_array($requestParts[0] ?? '', $fleetRefreshRouteNames, true) || in_array($requestParts[1] ?? '', $fleetRefreshRouteNames, true);
	$fleetRefreshLanguageValid = in_array($requestParts[0] ?? '', $CCpu->langkeys, true);
	$fleetRefreshLocalized = in_array($requestParts[1] ?? '', $fleetRefreshRouteNames, true);
	$fleetRefreshExpectedParts = $fleetRefreshLocalized ? 2 : 1;
	$fleetRefreshInvalidPath = $fleetRefreshRouteRequested && ($fleetRefreshLocalized ? !$fleetRefreshLanguageValid : false);
	$fleetRefreshInvalidPath = $fleetRefreshInvalidPath || ($fleetRefreshRouteRequested && count($requestParts) !== $fleetRefreshExpectedParts);
	$fleetRefreshLang = $fleetRefreshLocalized && $fleetRefreshLanguageValid ? $requestParts[0] : $CCpu->mainLang;
	
	// $$$$$ Impressum is a static legal page outside ws_cpu, so resolve its own isolated namespace.
	$impressumRefreshRouteNames = ['impressum', 'impressum.php'];
	$impressumRefreshRouteRequested = in_array($requestParts[0] ?? '', $impressumRefreshRouteNames, true) || in_array($requestParts[1] ?? '', $impressumRefreshRouteNames, true);
	$impressumRefreshLanguageValid = in_array($requestParts[0] ?? '', $CCpu->langkeys, true);
	$impressumRefreshLocalized = in_array($requestParts[1] ?? '', $impressumRefreshRouteNames, true);
	$impressumRefreshExpectedParts = $impressumRefreshLocalized ? 2 : 1;
	$impressumRefreshInvalidPath = $impressumRefreshRouteRequested && ($impressumRefreshLocalized ? !$impressumRefreshLanguageValid : false);
	$impressumRefreshInvalidPath = $impressumRefreshInvalidPath || ($impressumRefreshRouteRequested && count($requestParts) !== $impressumRefreshExpectedParts);
	$impressumRefreshLang = $impressumRefreshLocalized && $impressumRefreshLanguageValid ? $requestParts[0] : $CCpu->mainLang;
	
	
	// $$$$$ Capture the complete carselect staging namespace so invalid languages and extra segments receive the isolated 404.
	$carselectRefreshRouteRequested = in_array($requestParts[0] ?? '', $carselectRefreshRouteNames, true) || in_array($requestParts[1] ?? '', $carselectRefreshRouteNames, true);
	$carselectRefreshLanguageValid = in_array($requestParts[0] ?? '', $CCpu->langkeys, true);
	$carselectRefreshLocalized = in_array($requestParts[1] ?? '', $carselectRefreshRouteNames, true);
	$carselectRefreshExpectedParts = $carselectRefreshLocalized ? 2 : 1;
	$carselectRefreshInvalidPath = $carselectRefreshRouteRequested && ($carselectRefreshLocalized ? !$carselectRefreshLanguageValid : false);
	$carselectRefreshInvalidPath = $carselectRefreshInvalidPath || ($carselectRefreshRouteRequested && count($requestParts) !== $carselectRefreshExpectedParts);
	$carselectRefreshLang = $carselectRefreshLocalized && $carselectRefreshLanguageValid ? $requestParts[0] : $CCpu->mainLang;
	$refreshRouteLang = $CCpu->mainLang;
	if (count($requestParts) === 2 && in_array($requestParts[0], $CCpu->langkeys, true) && in_array($requestParts[1], $refreshRouteNames, true)) {
		$refreshRouteRequested = true;
		$refreshRouteLang = $requestParts[0];
	}
	if (count($requestParts) >= 2 && in_array($requestParts[0], $CCpu->langkeys, true) && in_array($requestParts[1], $airportRefreshRouteNames, true) && count($requestParts) <= 3) {
		$airportRefreshRouteRequested = true;
		$refreshRouteLang = $requestParts[0];
	}
	if (count($requestParts) >= 2 && in_array($requestParts[0], $CCpu->langkeys, true) && in_array($requestParts[1], $serviceRefreshRouteNames, true) && count($requestParts) <= 3) {
		$serviceRefreshRouteRequested = true;
		$refreshRouteLang = $requestParts[0]; // $$$$$ Use the explicit language prefix when resolving the localized service slug.
	}
	if (in_array($requestParts[1] ?? '', $destinationsRefreshRouteNames, true)) {
		$destinationsRefreshRouteRequested = true; // $$$$$ Capture localized and invalid-language namespace requests before the live ws_cpu router.
		$destinationsRefreshLanguageValid = in_array($requestParts[0] ?? '', $CCpu->langkeys, true);
		$destinationsRefreshInvalidPath = !$destinationsRefreshLanguageValid || count($requestParts) !== 2;
		if ($destinationsRefreshLanguageValid) {
			$refreshRouteLang = $requestParts[0]; // $$$$$ Resolve the localized directory without adding a ws_cpu staging record.
		}
	}
	if ($refreshRouteRequested) {
		$CCpu->lang=$refreshRouteLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang; // $$$$$ Match the normal multilingual request lifecycle.
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		$pageData = ['template' => 'home-figma-test'];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->homefigmatest();
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		echo $return;
		exit;
	}
	if ($airportRefreshRouteRequested) {
		$airportRefreshOffset = in_array($requestParts[0] ?? '', $CCpu->langkeys, true) ? 2 : 1;
		$airportRefreshIdentifier = $requestParts[$airportRefreshOffset] ?? ($_GET['airport'] ?? ($_GET['id'] ?? ''));
		$CCpu->lang=$refreshRouteLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang; // $$$$$ Match the normal multilingual request lifecycle.
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		$pageData = ['template' => 'airport-refresh-test', 'airport_refresh_identifier' => $airportRefreshIdentifier];

			require_once ('controllers/controller.php');
			$controllerobj=new controller();
			$return = $controllerobj->airportrefreshtest();
			// $$$$$ Handle refresh-only redirect and not-found results with real HTTP semantics before rendering any body.
			if (is_string($return)) {
				$airportRefreshResult = json_decode($return, true);
				if (is_array($airportRefreshResult) && ($airportRefreshResult['type'] ?? '') === 'redirect' && !empty($airportRefreshResult['data'])) {
					header('Location: ' . $airportRefreshResult['data'], true, 302);
					exit;
				}
				if (is_array($airportRefreshResult) && ($airportRefreshResult['type'] ?? '') === '404') {
					http_response_code(404);
					header('Content-Type: text/html; charset=utf-8');
					header('X-Robots-Tag: noindex, follow');
					echo $templates->render('airport-refresh-404', ['link' => $defaultLinks, 'refreshContent' => $airportRefreshResult['refreshContent'] ?? ['terms' => []]]); // $$$$$ Preserve translated shared navigation on refresh 404 responses.
					exit;
				}
			}
			mb_internal_encoding("UTF-8");
			header('Content-Type: text/html; charset=utf-8');
			header('X-Robots-Tag: noindex, follow'); // $$$$$ Reinforce the test page's HTML robots directive at the HTTP layer.
			echo $return;
		exit;
	}
	if ($serviceRefreshRouteRequested) {
		$serviceRefreshOffset = in_array($requestParts[0] ?? '', $CCpu->langkeys, true) ? 2 : 1;
		$serviceRefreshIdentifier = $requestParts[$serviceRefreshOffset] ?? ($_GET['service'] ?? ($_GET['id'] ?? ''));
		$CCpu->lang=$refreshRouteLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang; // $$$$$ Match the production multilingual request lifecycle on the staged service route.
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		$pageData = ['template' => 'services-refresh-test', 'service_refresh_identifier' => $serviceRefreshIdentifier];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->servicesrefreshtest();
		// $$$$$ Apply redirect and not-found semantics before any staged service response body is emitted.
		if (is_string($return)) {
			$serviceRefreshResult = json_decode($return, true);
			if (is_array($serviceRefreshResult) && ($serviceRefreshResult['type'] ?? '') === 'redirect' && !empty($serviceRefreshResult['data'])) {
				header('Location: ' . $serviceRefreshResult['data'], true, 302);
				exit;
			}
			if (is_array($serviceRefreshResult) && ($serviceRefreshResult['type'] ?? '') === '404') {
				http_response_code(404);
				header('Content-Type: text/html; charset=utf-8');
				header('X-Robots-Tag: noindex, follow');
				echo $templates->render('services-refresh-404', ['link' => $defaultLinks, 'refreshContent' => $serviceRefreshResult['refreshContent'] ?? ['terms' => []]]); // $$$$$ Render a service-specific staged 404 with shared translated navigation.
				exit;
			}
		}
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow'); // $$$$$ Keep every staged service response out of search indexes.
		echo $return;
		exit;
	}
	if ($destinationsRefreshRouteRequested) {
		// $$$$$ Initialize the staged directory through the same multilingual lifecycle as production pages.
		$CCpu->lang=$refreshRouteLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang;
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		$pageData = ['template' => 'destinations-refresh-test', 'destinations_refresh_invalid_path' => $destinationsRefreshInvalidPath]; // $$$$$ Let the controller return a staged 404 without querying directory records for malformed paths.

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->destinationsrefreshtest();
		// $$$$$ Apply named-route normalization and genuine refresh-only 404 semantics before rendering.
		if (is_string($return)) {
			$destinationsRefreshResult = json_decode($return, true);
			if (is_array($destinationsRefreshResult) && ($destinationsRefreshResult['type'] ?? '') === 'redirect' && !empty($destinationsRefreshResult['data'])) {
				header('Location: ' . $destinationsRefreshResult['data'], true, 302);
				exit;
			}
			if (is_array($destinationsRefreshResult) && ($destinationsRefreshResult['type'] ?? '') === '404') {
				http_response_code(404);
				header('Content-Type: text/html; charset=utf-8');
				header('X-Robots-Tag: noindex, follow');
				echo $templates->render('destinations-refresh-404', ['link' => $defaultLinks, 'refreshContent' => $destinationsRefreshResult['refreshContent'] ?? ['terms' => []]]); // $$$$$ Keep the staged directory error page translated and isolated.
				exit;
			}
		}
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow'); // $$$$$ Prevent indexing while allowing crawlers to follow production and staged airport links.
		echo $return;
		exit;
	}
	if ($citiesRefreshRouteRequested) {
		// $$$$$ Initialize the isolated city listing through the standard multilingual request lifecycle.
		$CCpu->lang=$citiesRefreshLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang;
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		$pageData = ['template' => 'cities-refresh-test', 'cities_refresh_invalid_path' => $citiesRefreshInvalidPath];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->citiesrefreshtest();
		// $$$$$ Apply reversible normalization and genuine listing 404 semantics before emitting a response body.
		if (is_string($return)) {
			$citiesRefreshResult = json_decode($return, true);
			if (is_array($citiesRefreshResult) && ($citiesRefreshResult['type'] ?? '') === 'redirect' && !empty($citiesRefreshResult['data'])) {
				header('Location: ' . $citiesRefreshResult['data'], true, 302);
				exit;
			}
			if (is_array($citiesRefreshResult) && ($citiesRefreshResult['type'] ?? '') === '404') {
				http_response_code(404);
				header('Content-Type: text/html; charset=utf-8');
				header('X-Robots-Tag: noindex, follow');
				echo $templates->render('cities-refresh-404', ['link' => $defaultLinks, 'refreshContent' => $citiesRefreshResult['refreshContent'] ?? ['terms' => []]]);
				exit;
			}
		}
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow');
		echo $return;
		exit;
	}
	// $$$$$ Fleet staging renders the refreshed fleet on a dedicated review URL while /ourfleet/ keeps its live renderer.
	if ($fleetRefreshRouteRequested) {
		$CCpu->lang=$fleetRefreshLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang;
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		// $$$$$ Malformed fleet staging paths reuse the existing production 404 renderer instead of a dedicated template.
		if ($fleetRefreshInvalidPath) {
			require_once ('controllers/controllerother.php');
			$controllerobj=new controllerother();
			$fleetRefreshNotFound = grandlane_refresh_apply_legacy_blue_shell((string) $controllerobj->page404());
			http_response_code(404);
			header('Content-Type: text/html; charset=utf-8');
			header('X-Robots-Tag: noindex, follow');
			echo $fleetRefreshNotFound;
			exit;
		}
		$pageData = ['template' => 'fleet-refresh-test'];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->fleetrefreshtest();
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow'); // $$$$$ Keep the staged fleet review route out of search indexes.
		echo $return;
		exit;
	}
	
	// $$$$$ Impressum renders the refreshed blue template directly because it has no ws_cpu page record.
	if ($impressumRefreshRouteRequested) {
		$CCpu->lang=$impressumRefreshLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang;
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		// $$$$$ Malformed Impressum paths reuse the existing production 404 renderer instead of a dedicated template.
		if ($impressumRefreshInvalidPath) {
			require_once ('controllers/controllerother.php');
			$controllerobj=new controllerother();
			$impressumRefreshNotFound = grandlane_refresh_apply_legacy_blue_shell((string) $controllerobj->page404());
			http_response_code(404);
			header('Content-Type: text/html; charset=utf-8');
			header('X-Robots-Tag: noindex, follow');
			echo $impressumRefreshNotFound;
			exit;
		}
		$pageData = ['template' => 'impressum'];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->impressum();
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		echo $return;
		exit;
	}
	
	// $$$$$ Carselect staging renders the refreshed booking step 2 on a dedicated review URL while /select-car/ keeps its live renderer.
	if ($carselectRefreshRouteRequested) {
		$CCpu->lang=$carselectRefreshLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang;
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		// $$$$$ Malformed carselect staging paths reuse the existing production 404 renderer instead of a dedicated template.
		if ($carselectRefreshInvalidPath) {
			require_once ('controllers/controllerother.php');
			$controllerobj=new controllerother();
			$carselectRefreshNotFound = grandlane_refresh_apply_legacy_blue_shell((string) $controllerobj->page404());
			http_response_code(404);
			header('Content-Type: text/html; charset=utf-8');
			header('X-Robots-Tag: noindex, follow');
			echo $carselectRefreshNotFound;
			exit;
		}
		$pageData = ['template' => 'carselect-refresh-test'];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->carselectrefreshtest();
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow'); // $$$$$ Keep the staged step-2 review route out of search indexes.
		echo $return;
		exit;
	}
	if ($cityRefreshRouteRequested) {
		// $$$$$ Initialize city detail staging independently from the live page-ID-23 template.
		$cityRefreshOffset = $cityRefreshLocalized ? 2 : 1;
		$cityRefreshIdentifier = $requestParts[$cityRefreshOffset] ?? ($_GET['city'] ?? ($_GET['id'] ?? ''));
		$CCpu->lang=$cityRefreshLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang;
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		$pageData = ['template' => 'city-refresh-test', 'city_refresh_identifier' => $cityRefreshIdentifier, 'city_refresh_invalid_path' => $cityRefreshInvalidPath];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->cityrefreshtest();
		// $$$$$ Resolve numeric aliases, named normalization, and staged city 404s before rendering.
		if (is_string($return)) {
			$cityRefreshResult = json_decode($return, true);
			if (is_array($cityRefreshResult) && ($cityRefreshResult['type'] ?? '') === 'redirect' && !empty($cityRefreshResult['data'])) {
				header('Location: ' . $cityRefreshResult['data'], true, 302);
				exit;
			}
			if (is_array($cityRefreshResult) && ($cityRefreshResult['type'] ?? '') === '404') {
				http_response_code(404);
				header('Content-Type: text/html; charset=utf-8');
				header('X-Robots-Tag: noindex, follow');
				echo $templates->render('city-refresh-404', ['link' => $defaultLinks, 'refreshContent' => $cityRefreshResult['refreshContent'] ?? ['terms' => []]]);
				exit;
			}
		}
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow');
		echo $return;
		exit;
	}
	if ($intercityRefreshRouteRequested) {
		// $$$$$ Initialize intercity staging through the normal multilingual lifecycle without invoking the live page-ID-39 template.
		$intercityRefreshOffset = $intercityRefreshLocalized ? 2 : 1;
		$intercityRefreshIdentifier = $requestParts[$intercityRefreshOffset] ?? ($_GET['intercity'] ?? ($_GET['id'] ?? ''));
		$CCpu->lang=$intercityRefreshLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();
		$_SESSION['last_lang'] = $CCpu->lang;
		$Db->setlang($CCpu->lang);
		$Main->lang = $CCpu->lang;
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
		$pageData = ['template' => 'intercity-refresh-test', 'intercity_refresh_identifier' => $intercityRefreshIdentifier, 'intercity_refresh_invalid_path' => $intercityRefreshInvalidPath];

		require_once ('controllers/controller.php');
		$controllerobj=new controller();
		$return = $controllerobj->intercityrefreshtest();
		// $$$$$ Apply numeric-alias normalization, translated named routes, and genuine staged 404 semantics before rendering.
		if (is_string($return)) {
			$intercityRefreshResult = json_decode($return, true);
			if (is_array($intercityRefreshResult) && ($intercityRefreshResult['type'] ?? '') === 'redirect' && !empty($intercityRefreshResult['data'])) {
				header('Location: ' . $intercityRefreshResult['data'], true, 302);
				exit;
			}
			if (is_array($intercityRefreshResult) && ($intercityRefreshResult['type'] ?? '') === '404') {
				http_response_code(404);
				header('Content-Type: text/html; charset=utf-8');
				header('X-Robots-Tag: noindex, follow');
				echo $templates->render('intercity-refresh-404', ['link' => $defaultLinks, 'refreshContent' => $intercityRefreshResult['refreshContent'] ?? ['terms' => []]]);
				exit;
			}
		}
		mb_internal_encoding("UTF-8");
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow'); // $$$$$ Keep the isolated intercity test page out of search indexes during review.
		echo $return;
		exit;
	}
	// $$$$$


	if( $Main->inject() ){	
		$CCpu->lang=$CCpu->mainLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();		
		$Db->setlang($CCpu->lang);	
		$Main->lang = $CCpu->lang; 		
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 			

		require_once ('controllers/controllerother.php');
		$controllerobj=new controllerother();			
		$return = $controllerobj->page404();
		// $$$$$ Apply the production blue shell to router-level 404 pages without changing their controller or status contract.
		$return = grandlane_refresh_apply_legacy_blue_shell((string) $return);
		// $$$$$ REFRESH PRODUCTION INJECTION 404 CONTRACT START
		http_response_code(404);
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow');
		// $$$$$ REFRESH PRODUCTION INJECTION 404 CONTRACT END
		echo $return;
		exit;
	}
	
	$pageData = $CCpu->GetCPU();
	if($pageData['status']==='404'){ 
		$CCpu->lang=$CCpu->mainLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();		
		$Db->setlang($CCpu->lang);	
		$Main->lang = $CCpu->lang; 		
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 			

		require_once ('controllers/controllerother.php');
		$controllerobj=new controllerother();			
		$return = $controllerobj->page404();
		// $$$$$ Apply the production blue shell to CPU router 404 pages.
		$return = grandlane_refresh_apply_legacy_blue_shell((string) $return);

		// $$$$$ REFRESH CUTOVER 404 CONTRACT START
		http_response_code(404);
		header('Content-Type: text/html; charset=utf-8');
		header('X-Robots-Tag: noindex, follow');
		// $$$$$ REFRESH CUTOVER 404 CONTRACT END
		echo $return;
		exit;
	}elseif($pageData['status']==='redirect'){ 
		header('HTTP/1.1 301 Moved Permanently');
		header("Location: ".$pageData['data']);
		exit;
	} 

	$Pagelinks = $CCpu->alterlinks($writelink);	
	$_SESSION['last_lang'] = $CCpu->lang;
	$Db->setlang($CCpu->lang);	
	$Main->lang = $CCpu->lang; 
	$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 	
	
	$defaultLinks=$CCpu->getPagesURLs();		

	require_once ('controllers/controller.php');
	$controllerobj=new controller();		

	$return = $controllerobj->{$pageData['template']}();
	if(is_string($return)){
		$arra=json_decode($return, true);
			if(is_array($arra)){
				if($arra['type']=='404'){
					require_once ('controllers/controllerother.php');
					$controllerobj=new controllerother();			
					$content = $controllerobj->page404();
					// $$$$$ Apply the same production blue shell to entity-level 404 pages.
					$content = grandlane_refresh_apply_legacy_blue_shell((string) $content);
					// $$$$$ REFRESH CUTOVER CONTROLLER 404 CONTRACT START
					http_response_code(404);
					header('Content-Type: text/html; charset=utf-8');
					header('X-Robots-Tag: noindex, follow');
					// $$$$$ REFRESH CUTOVER CONTROLLER 404 CONTRACT END
					echo $content;
				exit;
			}
		}
	}
	// $$$$$ REFRESH PRODUCTION LEGACY PAGE COVERAGE START
	// Style every remaining routed frontend template with the tested, scoped blue
	// theme while leaving its HTML structure, forms, sessions, and scripts intact.
	if (
		GRANDLANE_REFRESH_ENABLED
		&& is_string($return)
		&& in_array((string) ($pageData['template'] ?? ''), grandlane_refresh_legacy_blue_templates(), true)
		&& empty($GLOBALS['grandlaneRefreshHandledTemplates'][(string) ($pageData['template'] ?? '')]) // $$$$$ A controller-rendered refreshed page already ships its own styles, so the legacy blue shell must not be layered on top.
	) {
		$return = grandlane_refresh_apply_legacy_blue_shell($return);
	}
	// $$$$$ REFRESH PRODUCTION LEGACY PAGE COVERAGE END
	mb_internal_encoding("UTF-8");
	header('Content-Type: text/html; charset=utf-8');	
	echo $return;
	die;	 

?>

