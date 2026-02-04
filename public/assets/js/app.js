$(function () {
	"use strict";

	/* =====================================================
	   HELPERS (ADDED – NON-DESTRUCTIVE)
	===================================================== */

	const THEME_KEYS = [
		'light-theme','dark-theme','semi-dark','minimal-theme',
		'color-header',
		'headercolor1','headercolor2','headercolor3','headercolor4',
		'headercolor5','headercolor6','headercolor7','headercolor8',
		'color-sidebar',
		'sidebarcolor1','sidebarcolor2','sidebarcolor3','sidebarcolor4',
		'sidebarcolor5','sidebarcolor6','sidebarcolor7','sidebarcolor8'
	];

	function cleanThemeClasses() {
		$('html').removeClass(THEME_KEYS.join(' '));
	}

	function saveTheme(data) {
		$.post(THEME_UPDATE_URL, {
			...data,
			_token: CSRF_TOKEN
		});
	}

	/* =====================================================
	   ORIGINAL CODE (UNCHANGED)
	===================================================== */

	new PerfectScrollbar(".header-message-list");
	new PerfectScrollbar(".header-notifications-list");

	$(".mobile-search-icon").on("click", function () {
		$(".search-bar").addClass("full-search-bar");
	});

	$(".search-close").on("click", function () {
		$(".search-bar").removeClass("full-search-bar");
	});

	$(".mobile-toggle-menu").on("click", function () {
		$(".wrapper").toggleClass("toggled");
	});

	$(".toggle-icon").click(function () {
		$(".wrapper").hasClass("toggled")
			? ($(".wrapper").removeClass("toggled"), $(".sidebar-wrapper").unbind("hover"))
			: ($(".wrapper").addClass("toggled"), $(".sidebar-wrapper").hover(
				function () { $(".wrapper").addClass("sidebar-hovered"); },
				function () { $(".wrapper").removeClass("sidebar-hovered"); }
			));
	});

	$(window).on("scroll", function () {
		$(this).scrollTop() > 300 ? $(".back-to-top").fadeIn() : $(".back-to-top").fadeOut();
	});

	$(".back-to-top").on("click", function () {
		$("html, body").animate({ scrollTop: 0 }, 600);
		return false;
	});

	$("#menu").metisMenu();

	$(".switcher-btn").on("click", function () {
		$(".switcher-wrapper").toggleClass("switcher-toggled");
	});

	$(".close-switcher").on("click", function () {
		$(".switcher-wrapper").removeClass("switcher-toggled");
	});

	/* =====================================================
	   THEME MODES (UPGRADED – NO OVERWRITE)
	===================================================== */

	$("#lightmode").on("click", function () {
		cleanThemeClasses();
		$("html").addClass("light-theme");
		saveTheme({ theme_mode: 'light' });
	});

	$("#darkmode").on("click", function () {
		cleanThemeClasses();
		$("html").addClass("dark-theme");
		saveTheme({ theme_mode: 'dark' });
	});

	$("#semidark").on("click", function () {
		cleanThemeClasses();
		$("html").addClass("semi-dark");
		saveTheme({ theme_mode: 'semi-dark' });
	});

	$("#minimaltheme").on("click", function () {
		cleanThemeClasses();
		$("html").addClass("minimal-theme");
		saveTheme({ theme_mode: 'minimal' });
	});

	/* =====================================================
	   HEADER COLORS (UPGRADED)
	===================================================== */

	$('[id^=headercolor]').on('click', function () {
		const color = this.id;
		cleanThemeClasses();
		$("html").addClass("color-header " + color);
		saveTheme({ header_color: color });
	});

	/* =====================================================
	   SIDEBAR COLORS (UPGRADED)
	===================================================== */

	$('[id^=sidebarcolor]').on('click', function () {
		const color = this.id;
		cleanThemeClasses();
		$("html").addClass("color-sidebar " + color);
		saveTheme({ sidebar_color: color });
	});

	/* =====================================================
	   RESTORE SAVED THEME (ON LOAD)
	===================================================== */

	if (window.SAVED_THEME) {
		cleanThemeClasses();

		if (SAVED_THEME.theme_mode) {
			if (SAVED_THEME.theme_mode === 'semi-dark') {
				$('html').addClass('semi-dark');
			} else {
				$('html').addClass(SAVED_THEME.theme_mode + '-theme');
			}
		}

		if (SAVED_THEME.header_color) {
			$('html').addClass('color-header ' + SAVED_THEME.header_color);
		}

		if (SAVED_THEME.sidebar_color) {
			$('html').addClass('color-sidebar ' + SAVED_THEME.sidebar_color);
		}
	}

});
