(function () {
    "use strict";

    var grandlaneRefreshScript = document.currentScript; // $$$$$ Retain the executing asset URL before deferred initialization loses currentScript.

    // $$$$$ Replace unavailable refreshed-page media with one locally owned neutral illustration.
    function initGrandlaneImageFallbacks() {
        var page = document.querySelector(".grandlane-page");
        var activeScript = grandlaneRefreshScript;
        var scriptSource = activeScript && activeScript.src ? activeScript.src : "";
        var fallbackUrl = scriptSource
            ? scriptSource.replace(/js\/home-figma-test\.js(?:\?.*)?$/i, "images/grandlane-image-placeholder.svg")
            : "/images/grandlane-image-placeholder.svg";

        if (!page) {
            return;
        }

        function replaceBrokenImage(image) {
            if (!image || image.hasAttribute("data-gl-no-image-fallback") || image.dataset.glFallbackApplied === "true") {
                return;
            }

            image.dataset.glFallbackApplied = "true";
            image.removeAttribute("srcset");
            image.src = fallbackUrl;
        }

        // Image load errors do not bubble, so listen during capture for lazy and dynamically inserted media.
        document.addEventListener("error", function (event) {
            var target = event.target;

            if (target && target.tagName === "IMG" && page.contains(target)) {
                replaceBrokenImage(target);
            }
        }, true);

        page.querySelectorAll("img").forEach(function (image) {
            if (image.complete && image.naturalWidth === 0) {
                replaceBrokenImage(image);
            }
        });

        // Inline background artwork cannot emit an element error event; probe it once and replace only a failed URL.
        page.querySelectorAll('[style*="background-image"]').forEach(function (element) {
            var background = element.style.backgroundImage || "";
            var match = background.match(/url\(["']?([^"')]+)["']?\)/i);
            var source = match ? match[1] : "";
            var probe;

            if (!source || source === fallbackUrl || element.hasAttribute("data-gl-no-image-fallback")) {
                return;
            }

            probe = new Image();
            probe.addEventListener("error", function () {
                element.style.backgroundImage = 'url("' + fallbackUrl + '")';
                element.dataset.glFallbackApplied = "true";
            }, { once: true });
            probe.src = source;
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initGrandlaneImageFallbacks);
    } else {
        initGrandlaneImageFallbacks();
    }

    // $$$$$ Prevent the hero poster from flashing by revealing video only after its first frame is available.
    function initHomeFigmaHeroVideo() {
        var media = document.querySelector("[data-gl-hero-video-slot]");
        var video = media ? media.querySelector(".gl-hero__video") : null;

        if (!media || !video) {
            return;
        }

        function showVideo() {
            media.classList.remove("is-video-failed");
            media.classList.add("is-video-ready");
        }

        function showFallback() {
            media.classList.remove("is-video-ready");
            media.classList.add("is-video-failed");
        }

        video.addEventListener("loadeddata", showVideo, { once: true });
        video.addEventListener("canplay", showVideo, { once: true });
        video.addEventListener("error", showFallback, { once: true });

        if (video.readyState >= 2) {
            showVideo();
        } else {
            video.load();
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHomeFigmaHeroVideo);
    } else {
        initHomeFigmaHeroVideo();
    }

    // $$$$$ Keep the header fully transparent over the hero, then restore contrast once the page scrolls.
    function initHomeFigmaTransparentHeader() {
        var header = document.querySelector(".grandlane-page .gl-header--new");
        var updatePending = false;

        if (!header) {
            return;
        }

        function updateHeader() {
            header.classList.toggle("is-scrolled", window.scrollY > 32);
            updatePending = false;
        }

        function requestUpdate() {
            if (updatePending) {
                return;
            }

            updatePending = true;
            window.requestAnimationFrame(updateHeader);
        }

        updateHeader();
        window.addEventListener("scroll", requestUpdate, { passive: true });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHomeFigmaTransparentHeader);
    } else {
        initHomeFigmaTransparentHeader();
    }

    // $$$$$ Shared autoplaying fleet/review slider with controls, indicators, pause states and swipe gestures.
    function initHomeFigmaSliders() {
        document.querySelectorAll("[data-gl-slider]").forEach(function (slider) {
            var viewport = slider.querySelector("[data-gl-slider-viewport]");
            var track = slider.querySelector("[data-gl-slider-track]");
            var slides = Array.prototype.slice.call(slider.querySelectorAll("[data-gl-slider-slide]"));
            var section = slider.closest(".gl-section");
            var previous = section ? section.querySelector("[data-gl-slider-previous]") : null;
            var next = section ? section.querySelector("[data-gl-slider-next]") : null;
            var status = section ? section.querySelector("[data-gl-slider-status]") : null;
            var dots = slider.querySelector("[data-gl-slider-dots]");
            var delay = Math.max(3000, parseInt(slider.getAttribute("data-gl-slider-delay"), 10) || 3500);
            var activeIndex = 0;
            var maximumIndex = 0;
            var step = 0;
            var autoplayTimer = null;
            var resizeFrame = null;
            var pointerStartX = null;
            var pointerDeltaX = 0;
            var reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

            if (!viewport || !track || slides.length < 2) {
                return;
            }

            function formatIndex(value) {
                return String(value).padStart(2, "0");
            }

            function renderDots() {
                if (!dots) {
                    return;
                }

                dots.innerHTML = "";
                for (var index = 0; index <= maximumIndex; index += 1) {
                    var dot = document.createElement("button");
                    dot.type = "button";
                    dot.setAttribute("aria-label", "Go to slide " + (index + 1));
                    dot.setAttribute("data-gl-slider-dot", String(index));
                    dot.classList.toggle("is-active", index === activeIndex);
                    dots.appendChild(dot);
                }
            }

            function update(options) {
                var settings = options || {};
                activeIndex = Math.max(0, Math.min(activeIndex, maximumIndex));
                track.style.transform = "translate3d(" + (-activeIndex * step) + "px, 0, 0)";

                if (status) {
                    status.textContent = formatIndex(activeIndex + 1) + " / " + formatIndex(maximumIndex + 1);
                }

                if (dots) {
                    dots.querySelectorAll("[data-gl-slider-dot]").forEach(function (dot, dotIndex) {
                        dot.classList.toggle("is-active", dotIndex === activeIndex);
                        dot.setAttribute("aria-current", dotIndex === activeIndex ? "true" : "false");
                    });
                }

                slides.forEach(function (slide, slideIndex) {
                    var visibleCount = Math.max(1, slides.length - maximumIndex);
                    var isVisible = slideIndex >= activeIndex && slideIndex < activeIndex + visibleCount;
                    slide.setAttribute("aria-hidden", isVisible ? "false" : "true");
                });

                if (settings.restart) {
                    restartAutoplay();
                }
            }

            function measure() {
                var firstSlide = slides[0];
                var trackStyle = window.getComputedStyle(track);
                var gap = parseFloat(trackStyle.columnGap || trackStyle.gap) || 0;
                var slideWidth = firstSlide.getBoundingClientRect().width;
                var visibleCount = Math.max(1, Math.round((viewport.clientWidth + gap) / (slideWidth + gap)));

                step = slideWidth + gap;
                maximumIndex = Math.max(0, slides.length - visibleCount);
                activeIndex = Math.min(activeIndex, maximumIndex);
                renderDots();
                update();

                slider.classList.toggle("has-multiple-pages", maximumIndex > 0);
                if (previous) {
                    previous.disabled = maximumIndex === 0;
                }
                if (next) {
                    next.disabled = maximumIndex === 0;
                }
            }

            function move(direction, restart) {
                if (maximumIndex === 0) {
                    return;
                }

                activeIndex += direction;
                if (activeIndex > maximumIndex) {
                    activeIndex = 0;
                } else if (activeIndex < 0) {
                    activeIndex = maximumIndex;
                }
                update({ restart: restart });
            }

            function stopAutoplay() {
                if (autoplayTimer !== null) {
                    window.clearInterval(autoplayTimer);
                    autoplayTimer = null;
                }
            }

            function startAutoplay() {
                stopAutoplay();
                // $$$$$ Keep the 3.5-second rotation paused throughout pointer or keyboard interaction.
                if (maximumIndex === 0 || reducedMotion.matches || document.hidden || section.matches(":hover") || section.contains(document.activeElement)) {
                    return;
                }
                autoplayTimer = window.setInterval(function () {
                    move(1, false);
                }, delay);
            }

            function restartAutoplay() {
                startAutoplay();
            }

            if (previous) {
                previous.addEventListener("click", function () {
                    move(-1, true);
                });
            }
            if (next) {
                next.addEventListener("click", function () {
                    move(1, true);
                });
            }
            if (dots) {
                dots.addEventListener("click", function (event) {
                    var dot = event.target.closest("[data-gl-slider-dot]");
                    if (!dot) {
                        return;
                    }
                    activeIndex = parseInt(dot.getAttribute("data-gl-slider-dot"), 10) || 0;
                    update({ restart: true });
                });
            }

            section.addEventListener("pointerenter", stopAutoplay);
            section.addEventListener("pointerleave", startAutoplay);
            section.addEventListener("focusin", stopAutoplay);
            section.addEventListener("focusout", function (event) {
                if (!section.contains(event.relatedTarget)) {
                    startAutoplay();
                }
            });

            viewport.addEventListener("pointerdown", function (event) {
                pointerStartX = event.clientX;
                pointerDeltaX = 0;
                slider.classList.add("is-dragging");
                stopAutoplay();
            });
            viewport.addEventListener("pointermove", function (event) {
                if (pointerStartX === null) {
                    return;
                }
                pointerDeltaX = event.clientX - pointerStartX;
            });
            viewport.addEventListener("pointerup", function () {
                if (pointerStartX === null) {
                    return;
                }
                slider.classList.remove("is-dragging");
                if (Math.abs(pointerDeltaX) > 48) {
                    move(pointerDeltaX < 0 ? 1 : -1, false);
                } else {
                    update();
                }
                pointerStartX = null;
                pointerDeltaX = 0;
                startAutoplay();
            });
            viewport.addEventListener("pointercancel", function () {
                slider.classList.remove("is-dragging");
                pointerStartX = null;
                pointerDeltaX = 0;
                update();
                startAutoplay();
            });

            window.addEventListener("resize", function () {
                if (resizeFrame !== null) {
                    window.cancelAnimationFrame(resizeFrame);
                }
                resizeFrame = window.requestAnimationFrame(function () {
                    resizeFrame = null;
                    measure();
                    startAutoplay();
                });
            });
            document.addEventListener("visibilitychange", function () {
                if (document.hidden) {
                    stopAutoplay();
                } else {
                    startAutoplay();
                }
            });

            measure();
            startAutoplay();
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHomeFigmaSliders);
    } else {
        initHomeFigmaSliders();
    }

    function closestPage(element) {
        return element.closest(".grandlane-page");
    }

    // $$$$$ Close the mobile navigation and reset any open nested selector menus.
    function closeHomeMobileMenu(nav, menuToggle) {
        if (nav) {
            nav.classList.remove("is-open");
            nav.querySelectorAll(".show").forEach(function (openDropdown) {
                openDropdown.classList.remove("show");
            });
            nav.querySelectorAll('[aria-expanded="true"]').forEach(function (expandedControl) {
                expandedControl.setAttribute("aria-expanded", "false");
            });
        }

        if (menuToggle) {
            menuToggle.setAttribute("aria-expanded", "false");
        }
    }

    document.addEventListener("click", function (event) {
        var menuToggle = event.target.closest(".gl-menu-toggle");
        if (menuToggle) {
            var nav = document.getElementById(menuToggle.getAttribute("aria-controls"));
            var expanded = menuToggle.getAttribute("aria-expanded") === "true";

            if (expanded) {
                closeHomeMobileMenu(nav, menuToggle);
            } else {
                menuToggle.setAttribute("aria-expanded", "true");
                if (nav) {
                    nav.classList.add("is-open");
                }
            }
            return;
        }

        // $$$$$ Dismiss the hamburger menu when a pointer click lands anywhere outside it.
        var openMobileNav = document.querySelector(".gl-nav--new.is-open");
        if (openMobileNav && !event.target.closest(".gl-nav--new")) {
            closeHomeMobileMenu(openMobileNav, document.querySelector('.gl-menu-toggle[aria-expanded="true"]'));
        }

        var tab = event.target.closest("[data-gl-tab]");
        if (tab) {
            var page = closestPage(tab);
            var booking = tab.closest(".gl-booking");
            var destinationLabel = booking ? booking.querySelector(".gl-booking__grid label:nth-child(2) span") : null;
            var destinationInput = booking ? booking.querySelector(".gl-booking__grid label:nth-child(2) input") : null;

            if (page) {
                page.querySelectorAll("[data-gl-tab]").forEach(function (button) {
                    button.classList.toggle("is-active", button === tab);
                });
            }

            if (destinationLabel && destinationInput) {
                if (tab.getAttribute("data-gl-tab") === "hourly") {
                    destinationLabel.textContent = "Duration";
                    destinationInput.placeholder = "3 hours minimum";
                } else {
                    destinationLabel.textContent = "To";
                    destinationInput.placeholder = "Destination";
                }
            }
            return;
        }

        var faqButton = event.target.closest(".gl-faq button");
        if (faqButton) {
            var faq = faqButton.closest(".gl-faq");
            if (faq) {
                // $$$$$ Keep the visible cross/plus, aria state, and open FAQ row synchronized.
                var faqWillOpen = !faq.classList.contains("is-open");
                var faqList = faq.closest(".gl-faq-list");

                if (faqWillOpen && faqList) {
                    faqList.querySelectorAll(".gl-faq.is-open").forEach(function (openFaq) {
                        var openButton = openFaq.querySelector("button");
                        var openToggle = openFaq.querySelector(".gl-faq__toggle");

                        openFaq.classList.remove("is-open");
                        if (openButton) {
                            openButton.setAttribute("aria-expanded", "false");
                        }
                        if (openToggle) {
                            openToggle.textContent = "+";
                        }
                    });
                }

                faq.classList.toggle("is-open", faqWillOpen);
                faqButton.setAttribute("aria-expanded", faqWillOpen ? "true" : "false");

                var faqToggle = faqButton.querySelector(".gl-faq__toggle");
                if (faqToggle) {
                    faqToggle.textContent = faqWillOpen ? "×" : "+";
                }
            }
            return;
        }
    });

    // $$$$$ Keyboard dismissal mirrors outside-click behavior for the mobile menu.
    document.addEventListener("keydown", function (event) {
        if (event.key !== "Escape") {
            return;
        }

        var openMobileNav = document.querySelector(".gl-nav--new.is-open");
        if (openMobileNav) {
            var activeMenuToggle = document.querySelector('.gl-menu-toggle[aria-expanded="true"]');
            closeHomeMobileMenu(openMobileNav, activeMenuToggle);
            if (activeMenuToggle && typeof activeMenuToggle.focus === "function") {
                activeMenuToggle.focus();
            }
        }
    });

    // $$$$$ Desktop widths show the wide navigation, so never leave the mobile panel stuck open after a resize or rotation.
    window.addEventListener("resize", function () {
        if (window.innerWidth <= 1180) {
            return;
        }

        var openMobileNav = document.querySelector(".gl-nav--new.is-open");
        if (openMobileNav) {
            closeHomeMobileMenu(openMobileNav, document.querySelector('.gl-menu-toggle[aria-expanded="true"]'));
        }
    });

	    document.addEventListener("submit", function (event) {
	        var form = event.target;

	        if (form.matches("[data-gl-contact-form]")) {
	            event.preventDefault();

	            // $$$$$ Submit the refreshed contact card through the existing contact-us backend task.
	            var nameInput = form.querySelector("#gl-contact-name");
	            var emailInput = form.querySelector("#gl-contact-email");
	            var phoneInput = form.querySelector("#gl-contact-phone");
	            var messageInput = form.querySelector("#gl-contact-message");
	            var captchaInput = form.querySelector("#gl-contact-captcha");
	            var submitButton = form.querySelector("button[type='submit']");
	            var originalLabel = submitButton ? submitButton.dataset.originalLabel || submitButton.textContent : "";
	            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	            // $$$$$ Read localized validation/request copy rendered by the refreshed PHP content contract.
	            var formMessage = function (name, fallback) {
	                return form.getAttribute("data-" + name) || fallback;
	            };

	            if (!nameInput || !emailInput || !phoneInput || !messageInput || !captchaInput) {
	                return;
	            }

	            if (!nameInput.value.trim()) {
	                alert(formMessage("name-required", "Name field is required."));
	                nameInput.focus();
	                return;
	            }

	            if (!emailPattern.test(emailInput.value.trim())) {
	                alert(formMessage("email-required", "A valid email address is required."));
	                emailInput.focus();
	                return;
	            }

	            if (!phoneInput.value.trim()) {
	                alert(formMessage("phone-required", "Phone field is required."));
	                phoneInput.focus();
	                return;
	            }

	            if (!captchaInput.value.trim()) {
	                alert(formMessage("captcha-required", "Captcha field is required."));
	                captchaInput.focus();
	                return;
	            }

	            if (submitButton) {
	                submitButton.dataset.originalLabel = originalLabel;
	                submitButton.disabled = true;
	                submitButton.textContent = formMessage("sending", "Sending...");
	            }

	            var payload = new FormData(form);
	            payload.append("task", "contact-us");

	            if (typeof window.ajaxSend !== "function") {
	                if (submitButton) {
	                    submitButton.disabled = false;
	                    submitButton.textContent = originalLabel;
	                }
	                alert(formMessage("unavailable", "Contact form is unavailable right now."));
	                return;
	            }

	            window.ajaxSend(payload, function (callback) {
	                var response;
	                var captchaImage = document.getElementById("gl-contact-captcha-img");

	                try {
	                    response = JSON.parse(callback);
	                } catch (error) {
	                    response = { type: "error", text: formMessage("error", "Unable to send message right now.") };
	                }

	                if (submitButton) {
	                    submitButton.disabled = false;
	                    submitButton.textContent = originalLabel;
	                }

	                if (response.type === "ok") {
	                    alert(formMessage("success", "Thank you for contacting us."));
	                    form.reset();
	                } else {
	                    alert(response.text || formMessage("error", "Unable to send message right now."));
	                }

	                if (captchaImage) {
	                    captchaImage.src = captchaImage.src.split("?")[0] + "?img=" + Math.random();
	                }
	            }, true);

	            return;
	        }

	        if (form.matches(".gl-booking, .gl-contact-form")) {
	            event.preventDefault();
	            form.classList.add("is-submitted");

            var button = form.querySelector("button[type='submit']");
            if (!button) {
                return;
            }

            var originalLabel = button.dataset.originalLabel || button.textContent;
            button.dataset.originalLabel = originalLabel;
            button.textContent = form.matches(".gl-booking") ? "Concierge will contact you" : "Message received";

            window.setTimeout(function () {
                button.textContent = originalLabel;
                form.classList.remove("is-submitted");
            }, 2600);
	        }
	    });

	    document.addEventListener("click", function (event) {
	        var captchaButton = event.target.closest("[data-gl-refresh-captcha]");

	        if (captchaButton) {
	            // $$$$$ Refresh the contact-card captcha without relying on inline handlers.
	            var captchaImage = document.getElementById("gl-contact-captcha-img");
	            event.preventDefault();

	            if (captchaImage) {
	                captchaImage.src = captchaImage.src.split("?")[0] + "?img=" + Math.random();
	            }
	        }
	    });

    // $$$$$ Cosmetic labels and time enhancement for the reused live booking partial; safe when this script loads after DOMContentLoaded.
    function initHomeFigmaBooking() {
        var booking = document.querySelector(".grandlane-page .BookingFrom");

        if (!booking) {
            return;
        }

        if (booking.dataset.homeFigmaReady === "true") {
            return;
        }

        booking.dataset.homeFigmaReady = "true";

	        var oneWayTab = booking.querySelector('a[href="#OneWay"]');
	        var hourlyTab = booking.querySelector('a[href="#ByHour"]');
	        var buttons = booking.querySelectorAll(".btn-orange");  // ***** $$$$$ will need change btn-orange sleector or will just implement CSS level changes for now
	        var locationInputs = booking.querySelectorAll("#autocomplete_pickup, #autocomplete_destination, #autocomplete_PickupHourly");

        if (oneWayTab) {
            // $$$$$ Preserve the PHP-rendered one-way booking tab wording.
            oneWayTab.textContent = oneWayTab.textContent.trim() || "One Way";
        }

        if (hourlyTab) {
            // $$$$$ Preserve the PHP-rendered hourly booking tab wording.
            hourlyTab.textContent = hourlyTab.textContent.trim() || "By the hour";
        }

	        buttons.forEach(function (button) {
	            // $$$$$ Keep only the active-language label rendered by PHP; the booking search control has no decorative arrow.
	            var translatedLabel = button.textContent.trim() || "Search";
	            button.textContent = translatedLabel;
	        });

	        // $$$$$ Google Places appends PAC dropdowns to body, so position and style the active one from JS.
	        function initPlacesDropdownEnhancement() {
	            var runtimeStyleId = "gl-home-pac-style";
	            var activeLocationInput = null;
	            var activePacContainer = null; // $$$$$ Bind results to the field whose Google container actually changed.
	            var pacContainerByInput = new WeakMap(); // $$$$$ Reopen each field with its own cached Google suggestions.
	            var autocompleteByInput = new WeakMap(); // $$$$$ Verify selected places before clearing unfinished text.
	            var selectedPlaceByInput = new WeakMap(); // $$$$$ Retain the selected Google Place details for the focus dropdown.
	            var selectedSuggestionTimers = new WeakMap(); // $$$$$ Refresh predictions when a confirmed field is focused again.
	            var selectedPlaceDropdown = null;
	            var selectedPlaceDropdownInput = null;
	            var updateFrame = null;

	            if (!document.getElementById(runtimeStyleId)) {
	                var style = document.createElement("style");
	                style.id = runtimeStyleId;
	                style.textContent = [
	                    ".pac-container.gl-home-pac{display:block!important;overflow-y:auto!important;max-height:356px!important;height:auto!important;border:1px solid rgba(255,255,255,.2)!important;border-radius:12px!important;background:#101722!important;box-shadow:0 28px 70px rgba(3,10,18,.38)!important;padding:12px 0 32px!important;z-index:999999!important;color:#fff!important;font-family:Inter,Arial,sans-serif!important;}",
	                    ".pac-container.gl-home-pac-empty{display:none!important;}",
	                    ".pac-container.gl-home-pac-dismissed{display:none!important;visibility:hidden!important;}",
	                    ".pac-container.gl-home-pac .pac-item{position:relative!important;display:block!important;min-height:72px!important;padding:18px 22px 18px 66px!important;border-top:0!important;background:transparent!important;color:rgba(255,255,255,.68)!important;cursor:pointer!important;font-size:13px!important;line-height:1.4!important;white-space:normal!important;overflow:hidden!important;text-overflow:clip!important;}",
	                    ".pac-container.gl-home-pac .pac-item:hover,.pac-container.gl-home-pac .pac-item-selected{background:rgba(255,255,255,.08)!important;}",
	                    ".pac-container.gl-home-pac .pac-item::before{content:'';position:absolute;left:24px;top:21px;display:block;width:22px;height:22px;background:#fff;mask:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z'/%3E%3Ccircle cx='12' cy='10' r='3'/%3E%3C/svg%3E\") center/contain no-repeat;-webkit-mask:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z'/%3E%3Ccircle cx='12' cy='10' r='3'/%3E%3C/svg%3E\") center/contain no-repeat;}",
	                    ".pac-container.gl-home-pac .pac-item.gl-pac-airport::before{mask-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3.5S18 3 16.5 4.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 4 2 2 4 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2Z'/%3E%3C/svg%3E\");-webkit-mask-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3.5S18 3 16.5 4.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 4 2 2 4 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2Z'/%3E%3C/svg%3E\");}",
	                    ".pac-container.gl-home-pac .pac-item.gl-pac-hotel::before{mask-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z'/%3E%3Cpath d='M6 12H4a2 2 0 0 0-2 2v8h20v-8a2 2 0 0 0-2-2h-2'/%3E%3Cpath d='M10 6h4'/%3E%3Cpath d='M10 10h4'/%3E%3Cpath d='M10 14h4'/%3E%3C/svg%3E\");-webkit-mask-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z'/%3E%3Cpath d='M6 12H4a2 2 0 0 0-2 2v8h20v-8a2 2 0 0 0-2-2h-2'/%3E%3Cpath d='M10 6h4'/%3E%3Cpath d='M10 10h4'/%3E%3Cpath d='M10 14h4'/%3E%3C/svg%3E\");}",
	                    ".pac-container.gl-home-pac .pac-icon{display:none!important;}",
	                    ".pac-container.gl-home-pac .pac-item-query{display:block!important;margin:0 0 6px!important;color:#fff!important;font-size:16px!important;font-weight:700!important;line-height:1.25!important;}",
	                    ".pac-container.gl-home-pac .pac-item > span:not(.pac-icon):not(.pac-item-query),.pac-container.gl-home-pac .pac-item .pac-item-query + span{display:block!important;max-width:100%!important;color:rgba(255,255,255,.68)!important;font-size:13px!important;line-height:1.45!important;white-space:normal!important;word-break:normal!important;overflow-wrap:normal!important;}",
	                    ".pac-container.gl-home-pac .pac-matched{color:inherit!important;font-weight:inherit!important;}",
	                    ".pac-container.gl-home-pac .pac-logo::after{position:absolute!important;left:18px!important;bottom:9px!important;filter:brightness(1.25)!important;}",
	                    "@media(max-width:760px){.pac-container.gl-home-pac{left:16px!important;width:calc(100vw - 32px)!important;max-height:312px!important;}.pac-container.gl-home-pac .pac-item{min-height:76px!important;padding:17px 18px 17px 58px!important;}.pac-container.gl-home-pac .pac-item::before{left:22px!important;top:21px!important;width:19px!important;height:19px!important;}.pac-container.gl-home-pac .pac-item-query{font-size:15px!important;line-height:1.22!important;}.pac-container.gl-home-pac .pac-item > span:not(.pac-icon):not(.pac-item-query),.pac-container.gl-home-pac .pac-item .pac-item-query + span{font-size:13px!important;line-height:1.42!important;}}"
	                ].join("");
	                document.head.appendChild(style);
	            }

	            function getActivePacContainer() {
	                var containers = Array.prototype.slice.call(document.querySelectorAll(".pac-container"));
	                var visibleContainers = containers.filter(function (container) {
	                    var rect = container.getBoundingClientRect();
	                    var style = window.getComputedStyle(container);

	                    return style.visibility !== "hidden" && rect.width > 0 && rect.height > 0;
	                });

	                return visibleContainers[visibleContainers.length - 1] || containers[containers.length - 1] || null;
	            }

	            function getTwoFieldRect(input) {
	                var currentField = input.closest(".form-group");
	                var nextField = currentField ? currentField.nextElementSibling : null;
	                var currentRect = currentField ? currentField.getBoundingClientRect() : input.getBoundingClientRect();
	                var nextRect = nextField ? nextField.getBoundingClientRect() : currentRect;
	                var left = Math.min(currentRect.left, nextRect.left);
	                var right = Math.max(currentRect.right, nextRect.right);

	                if (window.innerWidth <= 760) {
	                    left = 16;
	                    right = window.innerWidth - 16;
	                }

	                return {
	                    left: left + window.pageXOffset,
	                    top: currentRect.bottom + window.pageYOffset + 12,
	                    width: Math.max(280, right - left)
	                };
	            }

	            function updateLocationClearButton(input) {
	                var clearButton = input.closest(".form-group") ? input.closest(".form-group").querySelector(".gl-location-clear") : null;
	                var isConfirmed = input.value.trim() !== "" && input.dataset.glPlaceConfirmedValue === input.value;

	                if (clearButton) {
	                    clearButton.classList.toggle("is-visible", isConfirmed);
	                }
	            }

	            function hideSelectedPlaceDropdown() {
	                if (selectedPlaceDropdown) {
	                    selectedPlaceDropdown.classList.remove("is-open");
	                    selectedPlaceDropdown.setAttribute("aria-hidden", "true");
	                }
	                selectedPlaceDropdownInput = null;
	            }

	            function positionSelectedPlaceDropdown() {
	                if (!selectedPlaceDropdown || !selectedPlaceDropdownInput || !selectedPlaceDropdown.classList.contains("is-open")) {
	                    return;
	                }

	                var rect = getTwoFieldRect(selectedPlaceDropdownInput);
	                selectedPlaceDropdown.style.left = rect.left + "px";
	                selectedPlaceDropdown.style.top = rect.top + "px";
	                selectedPlaceDropdown.style.width = rect.width + "px";
	            }

	            function getSelectedPlaceKind(place, inputValue) {
	                var types = place && Array.isArray(place.types) ? place.types : [];
	                var text = (inputValue || "").toLowerCase();

	                if (types.indexOf("airport") !== -1 || text.indexOf("airport") !== -1 || text.indexOf("flughafen") !== -1) {
	                    return "airport";
	                }
	                if (types.indexOf("lodging") !== -1 || text.indexOf("hotel") !== -1 || text.indexOf("resort") !== -1 || text.indexOf("inn") !== -1) {
	                    return "hotel";
	                }
	                return "location";
	            }

	            function showSelectedPlaceDropdown(input) {
	                var confirmedValue = input.dataset.glPlaceConfirmedValue || "";
	                var place = selectedPlaceByInput.get(input);
	                var autocompleteInstance = autocompleteByInput.get(input);

	                if ((!place || !place.geometry) && autocompleteInstance && typeof autocompleteInstance.getPlace === "function") {
	                    place = autocompleteInstance.getPlace();
	                }

	                if (!confirmedValue || input.value !== confirmedValue || !place || !place.geometry) {
	                    return false;
	                }

	                if (!selectedPlaceDropdown) {
	                    // $$$$$ Google removes native prediction rows after selection, so provide a stable selected-place row on refocus.
	                    selectedPlaceDropdown = document.createElement("div");
	                    selectedPlaceDropdown.className = "gl-selected-place-dropdown";
	                    selectedPlaceDropdown.setAttribute("role", "listbox");
	                    selectedPlaceDropdown.setAttribute("aria-hidden", "true");
	                    selectedPlaceDropdown.innerHTML = '<button type="button" class="gl-selected-place-row" role="option" aria-selected="true"><span class="gl-selected-place-copy"><strong></strong><small></small></span></button><span class="gl-selected-place-attribution">powered by Google</span>';
	                    selectedPlaceDropdown.addEventListener("mousedown", function (event) {
	                        event.preventDefault();
	                    });
	                    selectedPlaceDropdown.querySelector(".gl-selected-place-row").addEventListener("click", function () {
	                        hideSelectedPlaceDropdown();
	                    });
	                    document.body.appendChild(selectedPlaceDropdown);
	                }

	                var row = selectedPlaceDropdown.querySelector(".gl-selected-place-row");
	                var title = place.name || confirmedValue.split(",")[0] || confirmedValue;
	                var address = place.formatted_address || confirmedValue;
	                var kind = getSelectedPlaceKind(place, confirmedValue);

	                row.classList.remove("gl-selected-place-row--airport", "gl-selected-place-row--hotel", "gl-selected-place-row--location");
	                row.classList.add("gl-selected-place-row--" + kind);
	                row.querySelector("strong").textContent = title;
	                row.querySelector("small").textContent = address;
	                selectedPlaceDropdownInput = input;
	                selectedPlaceDropdown.classList.add("is-open");
	                selectedPlaceDropdown.setAttribute("aria-hidden", "false");
	                dismissPacContainers();
	                positionSelectedPlaceDropdown();
	                return true;
	            }

	            function classifyPacRows(container) {
	                container.querySelectorAll(".pac-item").forEach(function (item) {
	                    var text = item.textContent.toLowerCase();
	                    var airportMatch = text.indexOf("airport") !== -1 || text.indexOf("flughafen") !== -1 || /\b(zrh|gva|bsl|lhr|lgw|muc|mxp)\b/.test(text);
	                    var hotelMatch = text.indexOf("hotel") !== -1 || text.indexOf("resort") !== -1 || text.indexOf("inn") !== -1 || text.indexOf("hyatt") !== -1 || text.indexOf("ibis") !== -1 || text.indexOf("ramada") !== -1;

	                    item.classList.toggle("gl-pac-airport", airportMatch);
	                    item.classList.toggle("gl-pac-hotel", !airportMatch && hotelMatch);
	                });
	            }

	            function refreshPacDropdown() {
	                if (!activeLocationInput) {
	                    return;
	                }
	                if (selectedPlaceDropdown && selectedPlaceDropdown.classList.contains("is-open")) {
	                    // $$$$$ Keep native predictions suppressed while the confirmed selection row is displayed.
	                    return;
	                }

	                // $$$$$ Do not reuse the previously visible field's PAC container when focus moves From -> To.
	                var container = activePacContainer;

	                if (!container) {
	                    return;
	                }

	                // $$$$$ Do not show Google's empty powered-by shell on first focus before suggestions arrive.
	                if (!container.querySelector(".pac-item")) {
	                    container.classList.remove("gl-home-pac");
	                    container.classList.add("gl-home-pac-empty");
	                    container.style.setProperty("display", "none", "important");
	                    return;
	                }

	                var rect = getTwoFieldRect(activeLocationInput);
	                container.classList.remove("gl-home-pac-empty", "gl-home-pac-dismissed");
	                container.classList.add("gl-home-pac");
	                container.style.removeProperty("visibility"); // $$$$$ Cached selected-field suggestions must become visible again on focus.
	                container.style.setProperty("left", rect.left + "px", "important");
	                container.style.setProperty("top", rect.top + "px", "important");
	                container.style.setProperty("width", rect.width + "px", "important");
	                container.style.setProperty("display", "block", "important");
	                classifyPacRows(container);
	            }

	            function requestPacRefresh() {
	                if (updateFrame !== null) {
	                    window.cancelAnimationFrame(updateFrame);
	                }

	                updateFrame = window.requestAnimationFrame(function () {
	                    updateFrame = null;
	                    refreshPacDropdown();
	                    window.setTimeout(refreshPacDropdown, 80);
	                    window.setTimeout(refreshPacDropdown, 180);
	                });
	            }

	            function dismissPacContainers() {
	                document.querySelectorAll(".pac-container").forEach(function (container) {
	                    container.classList.add("gl-home-pac-dismissed");
	                    container.style.setProperty("display", "none", "important");
	                    container.style.setProperty("visibility", "hidden", "important");
	                });
	            }

	            function markInputSelection(input, place) {
	                // $$$$$ A confirmed Google place survives blur; unfinished typed searches are cleared.
	                input.dataset.glPlacePending = "false";
	                input.dataset.glPlaceConfirmedValue = input.value;
	                if (place && place.geometry) {
	                    selectedPlaceByInput.set(input, place);
	                }
	                updateLocationClearButton(input);
	            }

	            function bindGooglePlaceSelectionState() {
	                if (!window.google || !google.maps || !google.maps.event) {
	                    return false;
	                }

	                var bindings = [
	                    { input: document.getElementById("autocomplete_pickup"), instance: typeof autocompletePickup !== "undefined" ? autocompletePickup : null },
	                    { input: document.getElementById("autocomplete_destination"), instance: typeof autocompleteDestination !== "undefined" ? autocompleteDestination : null },
	                    { input: document.getElementById("autocomplete_PickupHourly"), instance: typeof autocompletePickupHourly !== "undefined" ? autocompletePickupHourly : null }
	                ];
	                var allReady = true;

	                bindings.forEach(function (binding) {
	                    if (!binding.input || !binding.instance) {
	                        allReady = false;
	                        return;
	                    }

	                    if (binding.input.dataset.glPlaceSelectionBound === "true") {
	                        autocompleteByInput.set(binding.input, binding.instance);
	                        return;
	                    }

	                    binding.input.dataset.glPlaceSelectionBound = "true";
	                    autocompleteByInput.set(binding.input, binding.instance);
	                    google.maps.event.addListener(binding.instance, "place_changed", function () {
	                        markInputSelection(binding.input, binding.instance.getPlace());
	                        binding.input.dataset.glPlaceChoosing = "false";
	                        hideSelectedPlaceDropdown();
	                        activeLocationInput = null;
	                        activePacContainer = null;
	                        dismissPacContainers();
	                    });
	                });

	                return allReady;
	            }

	            // $$$$$ Legacy autocomplete instances may initialize after this enhancement script.
	            var placeBindingAttempts = 0;
	            var placeBindingTimer = window.setInterval(function () {
	                placeBindingAttempts += 1;
	                if (bindGooglePlaceSelectionState() || placeBindingAttempts >= 40) {
	                    window.clearInterval(placeBindingTimer);
	                }
	            }, 100);

	            function refreshConfirmedFieldSuggestions(input) {
	                var confirmedValue = input.dataset.glPlaceConfirmedValue || "";
	                var existingTimer = selectedSuggestionTimers.get(input);

	                if (existingTimer) {
	                    window.clearTimeout(existingTimer);
	                }

	                if (!confirmedValue || input.value !== confirmedValue) {
	                    return;
	                }

	                if (showSelectedPlaceDropdown(input)) {
	                    // $$$$$ The stable selected row replaces Google's emptied post-selection prediction list.
	                    return;
	                }

	                selectedSuggestionTimers.set(input, window.setTimeout(function () {
	                    if (document.activeElement !== input || input.value !== confirmedValue) {
	                        return;
	                    }

	                    // $$$$$ Google empties PAC rows after selection; replay an input change without changing the saved address.
	                    var selectionStart = typeof input.selectionStart === "number" ? input.selectionStart : confirmedValue.length;
	                    var selectionEnd = typeof input.selectionEnd === "number" ? input.selectionEnd : confirmedValue.length;
	                    var probeValue = confirmedValue.length > 1 ? confirmedValue.slice(0, -1) : confirmedValue + " ";

	                    input.value = probeValue;
	                    input.dispatchEvent(new Event("input", { bubbles: true }));
	                    input.value = confirmedValue;
	                    input.dispatchEvent(new Event("input", { bubbles: true }));
	                    input.setSelectionRange(selectionStart, selectionEnd);
	                    input.dataset.glPlacePending = "false";
	                    requestPacRefresh();
	                }, 60));
	            }

	            locationInputs.forEach(function (input) {
	                var inputGroup = input.closest(".form-group");
	                if (inputGroup && !inputGroup.querySelector(".gl-location-clear")) {
	                    // $$$$$ Familiar icon-only clear control for confirmed pickup/drop-off selections.
	                    var clearButton = document.createElement("button");
	                    clearButton.type = "button";
	                    clearButton.className = "gl-location-clear";
	                    clearButton.setAttribute("aria-label", "Clear selected location");
	                    clearButton.setAttribute("title", "Clear selected location");
	                    clearButton.addEventListener("mousedown", function (event) {
	                        event.preventDefault();
	                        event.stopPropagation();
	                    });
	                    clearButton.addEventListener("click", function (event) {
	                        event.preventDefault();
	                        event.stopPropagation();
	                        input.value = "";
	                        input.dataset.glPlacePending = "false";
	                        input.dataset.glPlaceConfirmedValue = "";
	                        input.dataset.glPlaceChoosing = "false";
	                        selectedPlaceByInput.delete(input);
	                        pacContainerByInput.delete(input);
	                        activePacContainer = null;
	                        hideSelectedPlaceDropdown();
	                        dismissPacContainers();
	                        updateLocationClearButton(input);

	                        // $$$$$ Clear legacy persisted coordinates alongside the visible selected address.
	                        if (typeof window.saveDataForm === "function") {
	                            if (input.id === "autocomplete_pickup") {
	                                window.saveDataForm("one_way", "pickup", "");
	                                window.saveDataForm("one_way", "pickup_lat", "");
	                                window.saveDataForm("one_way", "pickup_lng", "");
	                                window.saveDataForm("one_way", "place_id", "");
	                            } else if (input.id === "autocomplete_destination") {
	                                window.saveDataForm("one_way", "destination", "");
	                                window.saveDataForm("one_way", "destination_lat", "");
	                                window.saveDataForm("one_way", "destination_lng", "");
	                            } else {
	                                window.saveDataForm("hourly", "pickup", "");
	                                window.saveDataForm("hourly", "pickup_lat", "");
	                                window.saveDataForm("hourly", "pickup_lng", "");
	                            }
	                        }

	                        input.dispatchEvent(new Event("change", { bubbles: true }));
	                        input.focus();
	                    });
	                    inputGroup.classList.add("has-location-clear");
	                    inputGroup.appendChild(clearButton);
	                }

	                ["focus", "input", "keydown", "keyup", "click"].forEach(function (eventName) {
	                    input.addEventListener(eventName, function (event) {
	                        if (activeLocationInput !== input) {
	                            // $$$$$ Switching fields starts with a clean popup instead of retaining the prior query/results.
	                            hideSelectedPlaceDropdown();
	                            dismissPacContainers();
	                            activePacContainer = pacContainerByInput.get(input) || null;
	                        }
	                        activeLocationInput = input;
	                        if (eventName === "input" && event.isTrusted) {
	                            // $$$$$ Typing the exact confirmed value again does not invalidate the selected place.
	                            input.dataset.glPlacePending = input.dataset.glPlaceConfirmedValue === input.value ? "false" : "true";
	                            if (input.dataset.glPlacePending === "true") {
	                                hideSelectedPlaceDropdown();
	                            }
	                            updateLocationClearButton(input);
	                        }
	                        if ((eventName === "focus" || eventName === "click") && input.dataset.glPlaceConfirmedValue === input.value) {
	                            refreshConfirmedFieldSuggestions(input);
	                        }
	                        requestPacRefresh();
	                    });
	                });

	                input.addEventListener("blur", function () {
	                    window.setTimeout(function () {
	                        var confirmedValue = input.dataset.glPlaceConfirmedValue || "";
	                        var autocompleteInstance = autocompleteByInput.get(input);
	                        var selectedPlace = autocompleteInstance && typeof autocompleteInstance.getPlace === "function" ? autocompleteInstance.getPlace() : null;
	                        var hasConfirmedValue = input.value.trim() !== "" && confirmedValue === input.value;

	                        if (hasConfirmedValue) {
	                            // $$$$$ Never reset text that still matches the place selected from Google's dropdown.
	                            input.dataset.glPlacePending = "false";
	                            input.dataset.glPlaceChoosing = "false";
	                            return;
	                        }

	                        if (!confirmedValue && selectedPlace && selectedPlace.geometry && input.value.trim() !== "") {
	                            // $$$$$ Recover selection state if Google's place_changed callback completed before binding.
	                            markInputSelection(input, selectedPlace);
	                            input.dataset.glPlaceChoosing = "false";
	                            return;
	                        }

	                        if (input.dataset.glPlaceChoosing === "true") {
	                            return;
	                        }

	                        if (input.dataset.glPlacePending === "true") {
	                            // $$$$$ Reset only an unselected search; preserve addresses chosen from Google.
	                            input.value = "";
	                            input.dataset.glPlacePending = "false";
	                            input.dataset.glPlaceConfirmedValue = "";
	                            selectedPlaceByInput.delete(input);
	                            updateLocationClearButton(input);
	                            input.dispatchEvent(new Event("change", { bubbles: true }));
	                        }
	                    }, 350);
	                });
	            });

	            document.addEventListener("mousedown", function (event) {
	                var clickedLocationInput = event.target.closest("#autocomplete_pickup, #autocomplete_destination, #autocomplete_PickupHourly");
	                var clickedPacItem = event.target.closest(".pac-container .pac-item");
	                var clickedSelectedPlace = event.target.closest(".gl-selected-place-dropdown");
	                if (clickedPacItem && activeLocationInput) {
	                    // $$$$$ Allow Google's click selection to finish before the input's blur cleanup runs.
	                    var choosingInput = activeLocationInput;
	                    choosingInput.dataset.glPlaceChoosing = "true";
	                    window.setTimeout(function () {
	                        choosingInput.dataset.glPlaceChoosing = "false";
	                    }, 1200);
	                }
	                if (!event.target.closest(".pac-container") && !clickedLocationInput && !clickedSelectedPlace) {
	                    // $$$$$ Keep the Google body-level dropdown hidden after outside-click so it cannot fall back to default styling.
	                    hideSelectedPlaceDropdown();
	                    activeLocationInput = null;
	                    activePacContainer = null;
	                    dismissPacContainers();
	                }
	            });

	            var pacObserver = new MutationObserver(function (mutations) {
	                mutations.forEach(function (mutation) {
	                    var mutationElement = mutation.target.nodeType === 1 ? mutation.target : mutation.target.parentElement;
	                    var container = mutationElement ? mutationElement.closest(".pac-container") : null;

	                    if (activeLocationInput && container && container.querySelector(".pac-item")) {
	                        hideSelectedPlaceDropdown();
	                        // $$$$$ Google's updated result container belongs to the currently edited input.
	                        if (activePacContainer && activePacContainer !== container) {
	                            activePacContainer.classList.add("gl-home-pac-dismissed");
	                            activePacContainer.style.setProperty("display", "none", "important");
	                            activePacContainer.style.setProperty("visibility", "hidden", "important");
	                        }
	                        activePacContainer = container;
	                        pacContainerByInput.set(activeLocationInput, container);
	                        container.classList.remove("gl-home-pac-dismissed", "gl-home-pac-empty");
	                        container.style.removeProperty("visibility");
	                    }
	                });
	                requestPacRefresh();
	            });
	            pacObserver.observe(document.body, { childList: true, subtree: true });

	            window.addEventListener("resize", function () {
	                requestPacRefresh();
	                positionSelectedPlaceDropdown();
	            });
	            window.addEventListener("scroll", function () {
	                requestPacRefresh();
	                positionSelectedPlaceDropdown();
	            }, { passive: true });
	        }

	        initPlacesDropdownEnhancement();

	        // $$$$$ Single visible time selector that syncs back to the original hour/min fields used by booking submission.
	        function pad(value) {
            return String(value).padStart(2, "0");
        }

        function formatDisplayTime(value) {
            var pieces = value.split(":");
            var hour = parseInt(pieces[0], 10);
            var minute = pieces[1] || "00";
            var suffix = hour >= 12 ? "PM" : "AM";
            var displayHour = hour % 12 || 12;

            return displayHour + ":" + minute + " " + suffix;
        }

        function parseDisplayDate(value) {
            var pieces = value.split("/");
            var date;

            if (pieces.length === 3) {
                date = new Date(parseInt(pieces[2], 10), parseInt(pieces[1], 10) - 1, parseInt(pieces[0], 10));
                if (!isNaN(date.getTime())) {
                    return date;
                }
            }

            return new Date();
        }

        function formatSubmitDate(date) {
            return pad(date.getDate()) + "/" + pad(date.getMonth() + 1) + "/" + date.getFullYear();
        }

        function normalizeSubmitDate(input) {
            // $$$$$ Keep refreshed booking dates padded after legacy scripts touch the field.
            if (input) {
                input.value = formatSubmitDate(parseDisplayDate(input.value));
            }
        }

        function syncOriginalTime(type, hourSelect, minuteSelect, value) {
            var pieces = value.split(":");

            if (pieces.length !== 2) {
                return;
            }

            hourSelect.value = pieces[0];
            minuteSelect.value = pieces[1];

            if (typeof window.saveDataForm === "function") {
                window.saveDataForm(type, "hours", pieces[0]);
                window.saveDataForm(type, "mins", pieces[1]);
            }
        }

        function refreshCombinedTime(hourSelect, minuteSelect, combinedSelect) {
            var hour = hourSelect.value || "00";
            var minute = minuteSelect.value || "00";
            var value = pad(hour) + ":" + pad(minute);

            combinedSelect.dataset.timeValue = value;
            combinedSelect.value = formatDisplayTime(value);
        }

	        function syncTimeDropdownSelection(dropdown, value) {
	            // $$$$$ Keep the current booking time visibly selected whenever the list opens.
	            dropdown.querySelectorAll(".gl-time-option").forEach(function (option) {
	                var isSelected = option.dataset.value === value;
	                option.classList.toggle("is-selected", isSelected);
	                option.setAttribute("aria-selected", isSelected ? "true" : "false");
	            });
	        }

        function buildTimeDropdown(comboInput, onSelect) {
            var dropdown = document.createElement("div");

            dropdown.className = "gl-time-dropdown";

            for (var hour = 0; hour < 24; hour += 1) {
                for (var minute = 0; minute < 60; minute += 15) {
                    var value = pad(hour) + ":" + pad(minute);
                    var option = document.createElement("button");

                    option.type = "button";
                    option.className = "gl-time-option";
                    option.dataset.value = value;
                    option.textContent = formatDisplayTime(value);

                    option.addEventListener("click", function (event) {
                        // $$$$$ Stop the parent time field click handler from reopening the dropdown.
                        event.preventDefault();
                        event.stopPropagation();
                        comboInput.dataset.timeValue = this.dataset.value;
                        comboInput.value = this.textContent;
                        onSelect(this.dataset.value);
	                        syncTimeDropdownSelection(dropdown, this.dataset.value);
                        dropdown.classList.remove("is-open");
                    });

                    dropdown.appendChild(option);
                }
            }

            return dropdown;
        }

        function enhanceTimeField(config) {
            var hourSelect = document.getElementById(config.hourId);
            var minuteSelect = document.getElementById(config.minuteId);
            var timeGroup = hourSelect ? hourSelect.closest(".mobiledate") : null;

            if (!hourSelect || !minuteSelect || !timeGroup) {
                return null;
            }

            var comboInput = timeGroup.querySelector(".gl-time-combo");
            var comboWrap = comboInput ? comboInput.closest(".gl-time-combo-wrap") : null;

            timeGroup.classList.add("is-time-combined");

            if (!comboInput) {
                var comboLabel = document.createElement("label");
                comboInput = document.createElement("input");
                comboWrap = document.createElement("div");

                comboWrap.className = "gl-time-combo-wrap";
                comboLabel.setAttribute("for", config.comboId);
                comboLabel.textContent = "Time";
                comboInput.id = config.comboId;
                comboInput.className = "gl-time-combo form-control";
                comboInput.type = "text";
                comboInput.readOnly = true;
                comboInput.setAttribute("aria-label", "Time");
                refreshCombinedTime(hourSelect, minuteSelect, comboInput);

                comboWrap.appendChild(comboLabel);
                comboWrap.appendChild(comboInput);
                timeGroup.appendChild(comboWrap);
            } else if (comboInput.value) {
                syncOriginalTime(config.type, hourSelect, minuteSelect, comboInput.value);
            } else {
                refreshCombinedTime(hourSelect, minuteSelect, comboInput);
            }

            // $$$$$ The custom time list is authoritative; suppress mobile software keyboards on its display field.
            comboInput.readOnly = true;
            comboInput.setAttribute("inputmode", "none");
            comboInput.setAttribute("aria-haspopup", "listbox");

            var selectTime = function (value) {
                syncOriginalTime(config.type, hourSelect, minuteSelect, value);
            };
            var timeDropdown = comboWrap.querySelector(".gl-time-dropdown") || buildTimeDropdown(comboInput, selectTime);

            if (!timeDropdown.parentNode) {
                comboWrap.appendChild(timeDropdown);
            }

	            if (comboInput.dataset.timeValue) {
	                comboInput.value = formatDisplayTime(comboInput.dataset.timeValue);
	                syncOriginalTime(config.type, hourSelect, minuteSelect, comboInput.dataset.timeValue);
	            }
	            syncTimeDropdownSelection(timeDropdown, comboInput.dataset.timeValue || "");

            timeGroup.addEventListener("click", function (event) {
                if (event.target.closest(".form-row")) {
                    return;
                }

                document.querySelectorAll(".gl-date-picker.is-open, .gl-time-dropdown.is-open").forEach(function (panel) {
                    if (panel !== timeDropdown) {
                        panel.classList.remove("is-open");
	                    }
	                });
	                var willOpen = !timeDropdown.classList.contains("is-open");
	                timeDropdown.classList.toggle("is-open", willOpen);

	                if (willOpen) {
	                    syncTimeDropdownSelection(timeDropdown, comboInput.dataset.timeValue || "");
	                    window.requestAnimationFrame(function () {
	                        var selectedOption = timeDropdown.querySelector(".gl-time-option.is-selected");
	                        if (selectedOption) {
	                            // $$$$$ Center the selected time inside the dropdown without moving the page.
	                            timeDropdown.scrollTop = Math.max(0, selectedOption.offsetTop - ((timeDropdown.clientHeight - selectedOption.offsetHeight) / 2));
	                        }
	                    });
	                }
            });

            return function () {
                if (!comboInput.value) {
                    refreshCombinedTime(hourSelect, minuteSelect, comboInput);
                }
            };
        }

        var refreshers = [
            enhanceTimeField({ type: "one_way", hourId: "getsshourss", minuteId: "minutesdsd1", comboId: "gl-time-oneway" }),
            enhanceTimeField({ type: "hourly", hourId: "getsshourss1", minuteId: "minutesdsd", comboId: "gl-time-hourly" })
        ].filter(Boolean);

        function buildDatePicker(input, type) {
            var group = input.closest(".datediv");
            var current = parseDisplayDate(input.value);
            var panel = document.createElement("div");
            var monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            var dayNames = ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"];

            if (!group || group.querySelector(".gl-date-picker")) {
                return;
            }

            // $$$$$ Use only the custom calendar on mobile and desktop instead of opening a text keyboard/native editor.
            input.readOnly = true;
            input.setAttribute("inputmode", "none");
            input.setAttribute("aria-haspopup", "dialog");

            panel.className = "gl-date-picker";
            group.classList.add("has-custom-date-picker");
            normalizeSubmitDate(input);

	            function render(monthDate) {
	                var year = monthDate.getFullYear();
	                var month = monthDate.getMonth();
	                var selectedDate = parseDisplayDate(input.value);
	                var firstDay = new Date(year, month, 1).getDay();
                var daysInMonth = new Date(year, month + 1, 0).getDate();
                var html = '<div class="gl-date-picker__head"><button type="button" data-gl-date-prev>‹</button><strong>' + monthNames[month] + ' ' + year + '</strong><button type="button" data-gl-date-next>›</button></div>';

                html += '<div class="gl-date-picker__grid gl-date-picker__days">';
                dayNames.forEach(function (day) {
                    html += '<span>' + day + '</span>';
                });
                html += '</div><div class="gl-date-picker__grid">';

                for (var blank = 0; blank < firstDay; blank += 1) {
                    html += '<span></span>';
	                }

	                for (var day = 1; day <= daysInMonth; day += 1) {
	                    var isSelectedDay = selectedDate.getFullYear() === year && selectedDate.getMonth() === month && selectedDate.getDate() === day;
	                    html += '<button type="button" data-gl-date-day="' + day + '" class="' + (isSelectedDay ? 'is-selected' : '') + '" aria-selected="' + (isSelectedDay ? 'true' : 'false') + '">' + day + '</button>';
	                }

                html += '</div>';
                panel.innerHTML = html;

                panel.querySelector("[data-gl-date-prev]").addEventListener("click", function (event) {
                    // $$$$$ Keep month navigation inside the custom calendar popup.
                    event.preventDefault();
                    event.stopPropagation();
                    current = new Date(year, month - 1, 1);
                    render(current);
                });

                panel.querySelector("[data-gl-date-next]").addEventListener("click", function (event) {
                    // $$$$$ Keep month navigation inside the custom calendar popup.
                    event.preventDefault();
                    event.stopPropagation();
                    current = new Date(year, month + 1, 1);
                    render(current);
                });

                panel.querySelectorAll("[data-gl-date-day]").forEach(function (button) {
                    button.addEventListener("click", function (event) {
                        event.preventDefault();
                        event.stopPropagation();
	                        var selected = new Date(year, month, parseInt(this.dataset.glDateDay, 10));
	                        input.value = formatSubmitDate(selected);
	                        panel.querySelectorAll("[data-gl-date-day]").forEach(function (dayButton) {
	                            dayButton.classList.remove("is-selected");
	                            dayButton.setAttribute("aria-selected", "false");
	                        });
	                        this.classList.add("is-selected");
	                        this.setAttribute("aria-selected", "true");
	                        panel.classList.remove("is-open");

                        if (typeof window.saveDataForm === "function") {
                            window.saveDataForm(type, "date", input.value);
                        }
                    });
                });
            }

            render(current);
            group.appendChild(panel);
            input.addEventListener("change", function () {
                normalizeSubmitDate(input);
            });
            input.addEventListener("blur", function () {
                normalizeSubmitDate(input);
            });

            group.addEventListener("click", function (event) {
                if (event.target.closest(".gl-date-picker")) {
                    return;
                }

                document.querySelectorAll(".gl-date-picker.is-open, .gl-time-dropdown.is-open").forEach(function (openPanel) {
                    if (openPanel !== panel) {
                        openPanel.classList.remove("is-open");
	                    }
	                });
	                var willOpen = !panel.classList.contains("is-open");
	                if (willOpen) {
	                    // $$$$$ Reopen on the selected date's month and refresh its highlighted day.
	                    current = parseDisplayDate(input.value);
	                    render(current);
	                }
	                panel.classList.toggle("is-open", willOpen);
            });

            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.datetimepicker) {
                try {
                    window.jQuery(input).datetimepicker("destroy");
                    window.setTimeout(function () {
                        normalizeSubmitDate(input);
                    }, 0);
                } catch (error) {
                    // $$$$$ Custom picker replaces the legacy visual picker on the refreshed home form.
                }
            }

            window.addEventListener("load", function () {
                // $$$$$ Legacy booking getDate() runs on load with unpadded dates; normalize after it finishes.
                window.setTimeout(function () {
                    normalizeSubmitDate(input);
                }, 0);
                window.setTimeout(function () {
                    normalizeSubmitDate(input);
                }, 150);
            });
        }

        buildDatePicker(document.getElementById("datetimepicker1"), "one_way");
        buildDatePicker(document.getElementById("datetimepicker3"), "hourly");

        document.addEventListener("click", function (event) {
            if (!event.target.closest(".has-custom-date-picker, .is-time-combined")) {
                document.querySelectorAll(".gl-date-picker.is-open, .gl-time-dropdown.is-open").forEach(function (panel) {
                    panel.classList.remove("is-open");
                });
            }
        });

        window.addEventListener("load", function () {
            window.setTimeout(function () {
                refreshers.forEach(function (refresh) {
                    refresh();
                });
            }, 0);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHomeFigmaBooking);
    } else {
        initHomeFigmaBooking();
    }

    // $$$$$ Scroll-linked Grandlane experience gallery: active text controls sticky image and progress.
    function initHomeFigmaExperience() {
        var section = document.querySelector("[data-gl-experience]");
        var panels = section ? Array.prototype.slice.call(section.querySelectorAll("[data-gl-experience-panel]")) : [];
        var images = section ? Array.prototype.slice.call(section.querySelectorAll("[data-gl-experience-image]")) : [];
        var progress = section ? Array.prototype.slice.call(section.querySelectorAll("[data-gl-experience-progress]")) : [];
        var grid = section ? section.querySelector(".gl-experience__grid") : null;
        var media = section ? section.querySelector(".gl-experience__media") : null;
        var experienceFrame = null;
        var experienceMetricsDirty = true;

        if (!section || !panels.length) {
            return;
        }

        function setActive(index) {
            var boundedIndex = Math.max(0, Math.min(index, panels.length - 1));

            panels.forEach(function (panel, panelIndex) {
                panel.classList.toggle("is-active", panelIndex === boundedIndex);
            });

            images.forEach(function (image, imageIndex) {
                image.classList.toggle("is-active", imageIndex === boundedIndex);
            });

            progress.forEach(function (bar, barIndex) {
                bar.classList.toggle("is-active", barIndex === boundedIndex);
            });
        }

        function getClosestPanelIndex() {
            var viewportMiddle = window.innerHeight / 2;
            var closestIndex = 0;
            var closestDistance = Infinity;

            panels.forEach(function (panel, index) {
                var rect = panel.getBoundingClientRect();
                var panelMiddle = rect.top + (rect.height / 2);
                var distance = Math.abs(panelMiddle - viewportMiddle);

                if (distance < closestDistance) {
                    closestDistance = distance;
                    closestIndex = index;
                }
            });

            return closestIndex;
        }

        // $$$$$ Pin the gallery with stable CSS states instead of moving it every animation frame.
        function refreshPinnedGallery() {
            if (!grid || !media || window.innerWidth <= 900) {
                if (media) {
                    media.classList.remove("is-scroll-fixed", "is-scroll-ended");
                    media.style.removeProperty("--gl-experience-left");
                    media.style.removeProperty("--gl-experience-width");
                    media.style.transform = "";
                }
                experienceMetricsDirty = true;
                return;
            }

            if (experienceMetricsDirty) {
                media.classList.remove("is-scroll-fixed", "is-scroll-ended");
                media.style.transform = "";

                var naturalMediaRect = media.getBoundingClientRect();
                media.style.setProperty("--gl-experience-left", naturalMediaRect.left + "px");
                media.style.setProperty("--gl-experience-width", naturalMediaRect.width + "px");
                experienceMetricsDirty = false;
            }

            var pageTop = window.pageYOffset;
            var gridTop = grid.getBoundingClientRect().top + pageTop;
            var stickyOffset = 132; // $$$$$ Match the lower gallery position beneath the fixed coupon and navigation.
            var startAt = gridTop - stickyOffset;
            var finishAt = gridTop + grid.offsetHeight - media.offsetHeight - stickyOffset;

            media.style.transform = "";
            media.classList.toggle("is-scroll-fixed", pageTop >= startAt && pageTop <= finishAt);
            media.classList.toggle("is-scroll-ended", pageTop > finishAt);
        }

        function refreshActivePanel() {
            // $$$$$ Use the visible scrolling copy panel to drive the sticky image state.
            setActive(getClosestPanelIndex());

            // $$$$$ Use fixed/ended states to prevent the image from jumping while scrolling in either direction.
            refreshPinnedGallery();
            return;

            // $$$$$ Keep the single image gallery fixed within the three-panel scroll track.
            if (!grid || !media || window.innerWidth <= 900) {
                if (media) {
                    media.style.transform = "";
                }
                return;
            }

            var gridTop = grid.getBoundingClientRect().top + window.pageYOffset;
            var stickyOffset = 112;
            var maximumTravel = Math.max(0, grid.offsetHeight - media.offsetHeight);
            var requestedTravel = window.pageYOffset + stickyOffset - gridTop;
            var boundedTravel = Math.max(0, Math.min(requestedTravel, maximumTravel));

            media.style.transform = "translate3d(0, " + Math.round(boundedTravel) + "px, 0)";
        }

        function requestExperienceRefresh() {
            if (experienceFrame !== null) {
                return;
            }

            experienceFrame = window.requestAnimationFrame(function () {
                experienceFrame = null;
                refreshActivePanel();
            });
        }

        window.addEventListener("scroll", requestExperienceRefresh, { passive: true });
        window.addEventListener("resize", function () {
            // $$$$$ Recalculate the fixed gallery width and left edge after responsive layout changes.
            experienceMetricsDirty = true;
            requestExperienceRefresh();
        });
        window.addEventListener("load", requestExperienceRefresh);
        refreshActivePanel();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHomeFigmaExperience);
    } else {
        initHomeFigmaExperience();
    }

    // $$$$$ Restore the legacy footer contact control without requiring the old custom.js bundle.
    function initHomeFigmaFooterActions() {
        var contactButton = document.getElementById("main-button");

        if (!contactButton || contactButton.dataset.glFooterReady === "true") {
            return;
        }

        contactButton.dataset.glFooterReady = "true";
        contactButton.addEventListener("click", function () {
            var isOpen = contactButton.classList.toggle("open");
            contactButton.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHomeFigmaFooterActions);
    } else {
        initHomeFigmaFooterActions();
    }

    // $$$$$ Before old inline search handlers run, copy the combined time value back into the original fields.
    document.addEventListener("click", function (event) {
        var button = event.target.closest(".grandlane-page .BookingFrom .btn-orange");
        var form = button ? button.closest("form") : null;
        var combo = form ? form.querySelector(".gl-time-combo") : null;

        if (combo) {
            combo.dispatchEvent(new Event("change", { bubbles: true }));
            if (combo.dataset.timeValue) {
                var hourField = form.querySelector("#getsshourss, #getsshourss1");
                var minuteField = form.querySelector("#minutesdsd1, #minutesdsd");
                var pieces = combo.dataset.timeValue.split(":");

                if (hourField && minuteField && pieces.length === 2) {
                    hourField.value = pieces[0];
                    minuteField.value = pieces[1];
                }
            }
        }
    }, true);
})();
