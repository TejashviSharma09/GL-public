function show(e, t, n, r) {
    if (null == e || "" == e || $("#alert__msg").length > 0) return !1;
    var a = 120;
    null == n && (n = 4500), null == t && (t = ""), null == r && (r = "");
    var l = $(window).width();
    l < 1025 && (a = 70), l < 360 && (a = 40);
    var o = document.createElement("div");
    $(o).attr("id", "alert__msg").addClass(r);
    var i = document.createElement("div");
    if (($(i).addClass("alert__title").text(e), $(o).append(i), "" != t)) {
        var d = document.createElement("div");
        $(d).addClass("alert_message").html(t), $(o).append(d);
    }
    var s,
        u = 450;
    l < 600 ? ((s = (l - (u = 0.8 * l)) / 2), $(o).css({ width: u + "px", top: a + "px", left: s + "px" })) : (e.length > 1e3 && (u = 600), (s = (l - u) / 2), $(o).css({ width: u + "px", top: a + "px", left: s + "px" }));
    var c = document.createElement("div");
    $(c).addClass("alert__ok").text('Close'),
        $(o).append(c),
        $("body").append(o),
        $(o).fadeIn(450),
        setTimeout(function () {
            $("#alert__msg")
                .fadeOut(400)
                .delay(500)
                .queue(function () {
                    $("#alert__msg").remove();
                });
        }, n);
}
function isInteger(e) {
    return (0 ^ e) == e;
}
function isEmail(e) {
    return /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/.test(e);
}
function getChar(e) {
    return null == e.which ? (e.keyCode < 32 ? null : String.fromCharCode(e.keyCode)) : 0 != e.which && 0 != e.charCode ? (e.which < 32 ? null : String.fromCharCode(e.which)) : null;
}
function loader() {
    $("body").prepend('<div id="loader"></div>');
}
function loader_destroy() {
    $("#loader").remove();
}

$("body").on("click", ".alert__ok", function () {
    $("#alert__msg")
        .fadeOut(400)
        .delay(500)
        .queue(function () {
            $("#alert__msg").remove();
        });
}),
$("body").on("keypress", ".num-field", function (e) {
    if (!((e = e || event).ctrlKey || e.altKey || e.metaKey)) {
        var t = getChar(e);
        if (null != t) return !(t < "0" || t > "9") && void 0;
    }
}),
(function (e) {
    (e.fn.loader = function (t) {
        var n = this,
            r = n.css("position");
        "static" === r && n.css("position", "relative");
        var a = document.createElement("div");
        return (
            e(a).addClass("local-cover"),
            n.append(a),
            null == t && (t = 2e3),
            (t = parseInt(t)),
            setTimeout(function () {
                e(a).remove(), n.css("position", r);
            }, t),
            n
        );
    }),
        (e.fn.unloader = function () {
            return e(this).find(".local-cover").remove(), this;
        });
})(jQuery);
