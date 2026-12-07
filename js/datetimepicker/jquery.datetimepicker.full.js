!(function (e) {
    "function" == typeof define && define.amd ? define(["jquery", "jquery-mousewheel", "date-functions"], e) : "object" == typeof exports ? (module.exports = e) : e(jQuery);
})(function (e) {
    "use strict";
    var t = {
            i18n: {
                ar: {
                    months: ["كانون الثاني", "شباط", "آذار", "نيسان", "مايو", "حزيران", "تموز", "آب", "أيلول", "تشرين الأول", "تشرين الثاني", "كانون الأول"],
                    dayOfWeekShort: ["ن", "ث", "ع", "خ", "ج", "س", "ح"],
                    dayOfWeek: ["الأحد", "الاثنين", "الثلاثاء", "الأربعاء", "الخميس", "الجمعة", "السبت", "الأحد"],
                },
                ro: {
                    months: ["Ianuarie", "Februarie", "Martie", "Aprilie", "Mai", "Iunie", "Iulie", "August", "Septembrie", "Octombrie", "Noiembrie", "Decembrie"],
                    dayOfWeekShort: ["Du", "Lu", "Ma", "Mi", "Jo", "Vi", "Sâ"],
                    dayOfWeek: ["Duminică", "Luni", "Marţi", "Miercuri", "Joi", "Vineri", "Sâmbătă"],
                },
                id: {
                    months: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"],
                    dayOfWeekShort: ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
                    dayOfWeek: ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"],
                },
                is: {
                    months: ["Janúar", "Febrúar", "Mars", "Apríl", "Maí", "Júní", "Júlí", "Ágúst", "September", "Október", "Nóvember", "Desember"],
                    dayOfWeekShort: ["Sun", "Mán", "Þrið", "Mið", "Fim", "Fös", "Lau"],
                    dayOfWeek: ["Sunnudagur", "Mánudagur", "Þriðjudagur", "Miðvikudagur", "Fimmtudagur", "Föstudagur", "Laugardagur"],
                },
                bg: {
                    months: ["Януари", "Февруари", "Март", "Април", "Май", "Юни", "Юли", "Август", "Септември", "Октомври", "Ноември", "Декември"],
                    dayOfWeekShort: ["Нд", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"],
                    dayOfWeek: ["Неделя", "Понеделник", "Вторник", "Сряда", "Четвъртък", "Петък", "Събота"],
                },
                fa: {
                    months: ["فروردین", "اردیبهشت", "خرداد", "تیر", "مرداد", "شهریور", "مهر", "آبان", "آذر", "دی", "بهمن", "اسفند"],
                    dayOfWeekShort: ["یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنجشنبه", "جمعه", "شنبه"],
                    dayOfWeek: ["یک‌شنبه", "دوشنبه", "سه‌شنبه", "چهارشنبه", "پنج‌شنبه", "جمعه", "شنبه", "یک‌شنبه"],
                },
                ru: {
                    months: ["Январь", "Февраль", "Март", "Апрель", "Май", "Июнь", "Июль", "Август", "Сентябрь", "Октябрь", "Ноябрь", "Декабрь"],
                    dayOfWeekShort: ["Вс", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"],
                    dayOfWeek: ["Воскресенье", "Понедельник", "Вторник", "Среда", "Четверг", "Пятница", "Суббота"],
                },
                uk: {
                    months: ["Січень", "Лютий", "Березень", "Квітень", "Травень", "Червень", "Липень", "Серпень", "Вересень", "Жовтень", "Листопад", "Грудень"],
                    dayOfWeekShort: ["Ндл", "Пнд", "Втр", "Срд", "Чтв", "Птн", "Сбт"],
                    dayOfWeek: ["Неділя", "Понеділок", "Вівторок", "Середа", "Четвер", "П'ятниця", "Субота"],
                },
                en: {
                    months: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
                    dayOfWeekShort: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
                    dayOfWeek: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
                },
                el: {
                    months: ["Ιανουάριος", "Φεβρουάριος", "Μάρτιος", "Απρίλιος", "Μάιος", "Ιούνιος", "Ιούλιος", "Αύγουστος", "Σεπτέμβριος", "Οκτώβριος", "Νοέμβριος", "Δεκέμβριος"],
                    dayOfWeekShort: ["Κυρ", "Δευ", "Τρι", "Τετ", "Πεμ", "Παρ", "Σαβ"],
                    dayOfWeek: ["Κυριακή", "Δευτέρα", "Τρίτη", "Τετάρτη", "Πέμπτη", "Παρασκευή", "Σάββατο"],
                },
                de: {
                    months: ["Januar", "Februar", "März", "April", "Mai", "Juni", "Juli", "August", "September", "Oktober", "November", "Dezember"],
                    dayOfWeekShort: ["So", "Mo", "Di", "Mi", "Do", "Fr", "Sa"],
                    dayOfWeek: ["Sonntag", "Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag"],
                },
                nl: {
                    months: ["januari", "februari", "maart", "april", "mei", "juni", "juli", "augustus", "september", "oktober", "november", "december"],
                    dayOfWeekShort: ["zo", "ma", "di", "wo", "do", "vr", "za"],
                    dayOfWeek: ["zondag", "maandag", "dinsdag", "woensdag", "donderdag", "vrijdag", "zaterdag"],
                },
                tr: {
                    months: ["Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran", "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık"],
                    dayOfWeekShort: ["Paz", "Pts", "Sal", "Çar", "Per", "Cum", "Cts"],
                    dayOfWeek: ["Pazar", "Pazartesi", "Salı", "Çarşamba", "Perşembe", "Cuma", "Cumartesi"],
                },
                fr: {
                    months: ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"],
                    dayOfWeekShort: ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam"],
                    dayOfWeek: ["dimanche", "lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi"],
                },
                es: {
                    months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    dayOfWeekShort: ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"],
                    dayOfWeek: ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                },
                th: {
                    months: ["มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"],
                    dayOfWeekShort: ["อา.", "จ.", "อ.", "พ.", "พฤ.", "ศ.", "ส."],
                    dayOfWeek: ["อาทิตย์", "จันทร์", "อังคาร", "พุธ", "พฤหัส", "ศุกร์", "เสาร์", "อาทิตย์"],
                },
                pl: {
                    months: ["styczeń", "luty", "marzec", "kwiecień", "maj", "czerwiec", "lipiec", "sierpień", "wrzesień", "październik", "listopad", "grudzień"],
                    dayOfWeekShort: ["nd", "pn", "wt", "śr", "cz", "pt", "sb"],
                    dayOfWeek: ["niedziela", "poniedziałek", "wtorek", "środa", "czwartek", "piątek", "sobota"],
                },
                pt: {
                    months: ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"],
                    dayOfWeekShort: ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sab"],
                    dayOfWeek: ["Domingo", "Segunda", "Terça", "Quarta", "Quinta", "Sexta", "Sábado"],
                },
                ch: { months: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"], dayOfWeekShort: ["日", "一", "二", "三", "四", "五", "六"] },
                se: { months: ["Januari", "Februari", "Mars", "April", "Maj", "Juni", "Juli", "Augusti", "September", "Oktober", "November", "December"], dayOfWeekShort: ["Sön", "Mån", "Tis", "Ons", "Tor", "Fre", "Lör"] },
                kr: {
                    months: ["1월", "2월", "3월", "4월", "5월", "6월", "7월", "8월", "9월", "10월", "11월", "12월"],
                    dayOfWeekShort: ["일", "월", "화", "수", "목", "금", "토"],
                    dayOfWeek: ["일요일", "월요일", "화요일", "수요일", "목요일", "금요일", "토요일"],
                },
                it: {
                    months: ["Gennaio", "Febbraio", "Marzo", "Aprile", "Maggio", "Giugno", "Luglio", "Agosto", "Settembre", "Ottobre", "Novembre", "Dicembre"],
                    dayOfWeekShort: ["Dom", "Lun", "Mar", "Mer", "Gio", "Ven", "Sab"],
                    dayOfWeek: ["Domenica", "Lunedì", "Martedì", "Mercoledì", "Giovedì", "Venerdì", "Sabato"],
                },
                da: {
                    months: ["January", "Februar", "Marts", "April", "Maj", "Juni", "July", "August", "September", "Oktober", "November", "December"],
                    dayOfWeekShort: ["Søn", "Man", "Tir", "Ons", "Tor", "Fre", "Lør"],
                    dayOfWeek: ["søndag", "mandag", "tirsdag", "onsdag", "torsdag", "fredag", "lørdag"],
                },
                no: {
                    months: ["Januar", "Februar", "Mars", "April", "Mai", "Juni", "Juli", "August", "September", "Oktober", "November", "Desember"],
                    dayOfWeekShort: ["Søn", "Man", "Tir", "Ons", "Tor", "Fre", "Lør"],
                    dayOfWeek: ["Søndag", "Mandag", "Tirsdag", "Onsdag", "Torsdag", "Fredag", "Lørdag"],
                },
                ja: {
                    months: ["1月", "2月", "3月", "4月", "5月", "6月", "7月", "8月", "9月", "10月", "11月", "12月"],
                    dayOfWeekShort: ["日", "月", "火", "水", "木", "金", "土"],
                    dayOfWeek: ["日曜", "月曜", "火曜", "水曜", "木曜", "金曜", "土曜"],
                },
                vi: {
                    months: ["Tháng 1", "Tháng 2", "Tháng 3", "Tháng 4", "Tháng 5", "Tháng 6", "Tháng 7", "Tháng 8", "Tháng 9", "Tháng 10", "Tháng 11", "Tháng 12"],
                    dayOfWeekShort: ["CN", "T2", "T3", "T4", "T5", "T6", "T7"],
                    dayOfWeek: ["Chủ nhật", "Thứ hai", "Thứ ba", "Thứ tư", "Thứ năm", "Thứ sáu", "Thứ bảy"],
                },
                sl: {
                    months: ["Januar", "Februar", "Marec", "April", "Maj", "Junij", "Julij", "Avgust", "September", "Oktober", "November", "December"],
                    dayOfWeekShort: ["Ned", "Pon", "Tor", "Sre", "Čet", "Pet", "Sob"],
                    dayOfWeek: ["Nedelja", "Ponedeljek", "Torek", "Sreda", "Četrtek", "Petek", "Sobota"],
                },
                cs: { months: ["Leden", "Únor", "Březen", "Duben", "Květen", "Červen", "Červenec", "Srpen", "Září", "Říjen", "Listopad", "Prosinec"], dayOfWeekShort: ["Ne", "Po", "Út", "St", "Čt", "Pá", "So"] },
                hu: {
                    months: ["Január", "Február", "Március", "Április", "Május", "Június", "Július", "Augusztus", "Szeptember", "Október", "November", "December"],
                    dayOfWeekShort: ["Va", "Hé", "Ke", "Sze", "Cs", "Pé", "Szo"],
                    dayOfWeek: ["vasárnap", "hétfő", "kedd", "szerda", "csütörtök", "péntek", "szombat"],
                },
                az: {
                    months: ["Yanvar", "Fevral", "Mart", "Aprel", "May", "Iyun", "Iyul", "Avqust", "Sentyabr", "Oktyabr", "Noyabr", "Dekabr"],
                    dayOfWeekShort: ["B", "Be", "Ça", "Ç", "Ca", "C", "Ş"],
                    dayOfWeek: ["Bazar", "Bazar ertəsi", "Çərşənbə axşamı", "Çərşənbə", "Cümə axşamı", "Cümə", "Şənbə"],
                },
                bs: {
                    months: ["Januar", "Februar", "Mart", "April", "Maj", "Jun", "Jul", "Avgust", "Septembar", "Oktobar", "Novembar", "Decembar"],
                    dayOfWeekShort: ["Ned", "Pon", "Uto", "Sri", "Čet", "Pet", "Sub"],
                    dayOfWeek: ["Nedjelja", "Ponedjeljak", "Utorak", "Srijeda", "Četvrtak", "Petak", "Subota"],
                },
                ca: {
                    months: ["Gener", "Febrer", "Març", "Abril", "Maig", "Juny", "Juliol", "Agost", "Setembre", "Octubre", "Novembre", "Desembre"],
                    dayOfWeekShort: ["Dg", "Dl", "Dt", "Dc", "Dj", "Dv", "Ds"],
                    dayOfWeek: ["Diumenge", "Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte"],
                },
                "en-GB": {
                    months: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
                    dayOfWeekShort: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
                    dayOfWeek: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
                },
                et: {
                    months: ["Jaanuar", "Veebruar", "Märts", "Aprill", "Mai", "Juuni", "Juuli", "August", "September", "Oktoober", "November", "Detsember"],
                    dayOfWeekShort: ["P", "E", "T", "K", "N", "R", "L"],
                    dayOfWeek: ["Pühapäev", "Esmaspäev", "Teisipäev", "Kolmapäev", "Neljapäev", "Reede", "Laupäev"],
                },
                eu: {
                    months: ["Urtarrila", "Otsaila", "Martxoa", "Apirila", "Maiatza", "Ekaina", "Uztaila", "Abuztua", "Iraila", "Urria", "Azaroa", "Abendua"],
                    dayOfWeekShort: ["Ig.", "Al.", "Ar.", "Az.", "Og.", "Or.", "La."],
                    dayOfWeek: ["Igandea", "Astelehena", "Asteartea", "Asteazkena", "Osteguna", "Ostirala", "Larunbata"],
                },
                fi: {
                    months: ["Tammikuu", "Helmikuu", "Maaliskuu", "Huhtikuu", "Toukokuu", "Kesäkuu", "Heinäkuu", "Elokuu", "Syyskuu", "Lokakuu", "Marraskuu", "Joulukuu"],
                    dayOfWeekShort: ["Su", "Ma", "Ti", "Ke", "To", "Pe", "La"],
                    dayOfWeek: ["sunnuntai", "maanantai", "tiistai", "keskiviikko", "torstai", "perjantai", "lauantai"],
                },
                gl: {
                    months: ["Xan", "Feb", "Maz", "Abr", "Mai", "Xun", "Xul", "Ago", "Set", "Out", "Nov", "Dec"],
                    dayOfWeekShort: ["Dom", "Lun", "Mar", "Mer", "Xov", "Ven", "Sab"],
                    dayOfWeek: ["Domingo", "Luns", "Martes", "Mércores", "Xoves", "Venres", "Sábado"],
                },
                hr: {
                    months: ["Siječanj", "Veljača", "Ožujak", "Travanj", "Svibanj", "Lipanj", "Srpanj", "Kolovoz", "Rujan", "Listopad", "Studeni", "Prosinac"],
                    dayOfWeekShort: ["Ned", "Pon", "Uto", "Sri", "Čet", "Pet", "Sub"],
                    dayOfWeek: ["Nedjelja", "Ponedjeljak", "Utorak", "Srijeda", "Četvrtak", "Petak", "Subota"],
                },
                ko: {
                    months: ["1월", "2월", "3월", "4월", "5월", "6월", "7월", "8월", "9월", "10월", "11월", "12월"],
                    dayOfWeekShort: ["일", "월", "화", "수", "목", "금", "토"],
                    dayOfWeek: ["일요일", "월요일", "화요일", "수요일", "목요일", "금요일", "토요일"],
                },
                lt: {
                    months: ["Sausio", "Vasario", "Kovo", "Balandžio", "Gegužės", "Birželio", "Liepos", "Rugpjūčio", "Rugsėjo", "Spalio", "Lapkričio", "Gruodžio"],
                    dayOfWeekShort: ["Sek", "Pir", "Ant", "Tre", "Ket", "Pen", "Šeš"],
                    dayOfWeek: ["Sekmadienis", "Pirmadienis", "Antradienis", "Trečiadienis", "Ketvirtadienis", "Penktadienis", "Šeštadienis"],
                },
                lv: {
                    months: ["Janvāris", "Februāris", "Marts", "Aprīlis ", "Maijs", "Jūnijs", "Jūlijs", "Augusts", "Septembris", "Oktobris", "Novembris", "Decembris"],
                    dayOfWeekShort: ["Sv", "Pr", "Ot", "Tr", "Ct", "Pk", "St"],
                    dayOfWeek: ["Svētdiena", "Pirmdiena", "Otrdiena", "Trešdiena", "Ceturtdiena", "Piektdiena", "Sestdiena"],
                },
                mk: {
                    months: ["јануари", "февруари", "март", "април", "мај", "јуни", "јули", "август", "септември", "октомври", "ноември", "декември"],
                    dayOfWeekShort: ["нед", "пон", "вто", "сре", "чет", "пет", "саб"],
                    dayOfWeek: ["Недела", "Понеделник", "Вторник", "Среда", "Четврток", "Петок", "Сабота"],
                },
                mn: {
                    months: ["1-р сар", "2-р сар", "3-р сар", "4-р сар", "5-р сар", "6-р сар", "7-р сар", "8-р сар", "9-р сар", "10-р сар", "11-р сар", "12-р сар"],
                    dayOfWeekShort: ["Дав", "Мяг", "Лха", "Пүр", "Бсн", "Бям", "Ням"],
                    dayOfWeek: ["Даваа", "Мягмар", "Лхагва", "Пүрэв", "Баасан", "Бямба", "Ням"],
                },
                "pt-BR": {
                    months: ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"],
                    dayOfWeekShort: ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb"],
                    dayOfWeek: ["Domingo", "Segunda", "Terça", "Quarta", "Quinta", "Sexta", "Sábado"],
                },
                sk: {
                    months: ["Január", "Február", "Marec", "Apríl", "Máj", "Jún", "Júl", "August", "September", "Október", "November", "December"],
                    dayOfWeekShort: ["Ne", "Po", "Ut", "St", "Št", "Pi", "So"],
                    dayOfWeek: ["Nedeľa", "Pondelok", "Utorok", "Streda", "Štvrtok", "Piatok", "Sobota"],
                },
                sq: {
                    months: ["Janar", "Shkurt", "Mars", "Prill", "Maj", "Qershor", "Korrik", "Gusht", "Shtator", "Tetor", "Nëntor", "Dhjetor"],
                    dayOfWeekShort: ["Die", "Hën", "Mar", "Mër", "Enj", "Pre", "Shtu"],
                    dayOfWeek: ["E Diel", "E Hënë", "E Martē", "E Mërkurë", "E Enjte", "E Premte", "E Shtunë"],
                },
                "sr-YU": {
                    months: ["Januar", "Februar", "Mart", "April", "Maj", "Jun", "Jul", "Avgust", "Septembar", "Oktobar", "Novembar", "Decembar"],
                    dayOfWeekShort: ["Ned", "Pon", "Uto", "Sre", "čet", "Pet", "Sub"],
                    dayOfWeek: ["Nedelja", "Ponedeljak", "Utorak", "Sreda", "Četvrtak", "Petak", "Subota"],
                },
                sr: {
                    months: ["јануар", "фебруар", "март", "април", "мај", "јун", "јул", "август", "септембар", "октобар", "новембар", "децембар"],
                    dayOfWeekShort: ["нед", "пон", "уто", "сре", "чет", "пет", "суб"],
                    dayOfWeek: ["Недеља", "Понедељак", "Уторак", "Среда", "Четвртак", "Петак", "Субота"],
                },
                sv: {
                    months: ["Januari", "Februari", "Mars", "April", "Maj", "Juni", "Juli", "Augusti", "September", "Oktober", "November", "December"],
                    dayOfWeekShort: ["Sön", "Mån", "Tis", "Ons", "Tor", "Fre", "Lör"],
                    dayOfWeek: ["Söndag", "Måndag", "Tisdag", "Onsdag", "Torsdag", "Fredag", "Lördag"],
                },
                "zh-TW": {
                    months: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"],
                    dayOfWeekShort: ["日", "一", "二", "三", "四", "五", "六"],
                    dayOfWeek: ["星期日", "星期一", "星期二", "星期三", "星期四", "星期五", "星期六"],
                },
                zh: {
                    months: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"],
                    dayOfWeekShort: ["日", "一", "二", "三", "四", "五", "六"],
                    dayOfWeek: ["星期日", "星期一", "星期二", "星期三", "星期四", "星期五", "星期六"],
                },
                he: {
                    months: ["ינואר", "פברואר", "מרץ", "אפריל", "מאי", "יוני", "יולי", "אוגוסט", "ספטמבר", "אוקטובר", "נובמבר", "דצמבר"],
                    dayOfWeekShort: ["א'", "ב'", "ג'", "ד'", "ה'", "ו'", "שבת"],
                    dayOfWeek: ["ראשון", "שני", "שלישי", "רביעי", "חמישי", "שישי", "שבת", "ראשון"],
                },
                hy: {
                    months: ["Հունվար", "Փետրվար", "Մարտ", "Ապրիլ", "Մայիս", "Հունիս", "Հուլիս", "Օգոստոս", "Սեպտեմբեր", "Հոկտեմբեր", "Նոյեմբեր", "Դեկտեմբեր"],
                    dayOfWeekShort: ["Կի", "Երկ", "Երք", "Չոր", "Հնգ", "Ուրբ", "Շբթ"],
                    dayOfWeek: ["Կիրակի", "Երկուշաբթի", "Երեքշաբթի", "Չորեքշաբթի", "Հինգշաբթի", "Ուրբաթ", "Շաբաթ"],
                },
                kg: {
                    months: ["Үчтүн айы", "Бирдин айы", "Жалган Куран", "Чын Куран", "Бугу", "Кулжа", "Теке", "Баш Оона", "Аяк Оона", "Тогуздун айы", "Жетинин айы", "Бештин айы"],
                    dayOfWeekShort: ["Жек", "Дүй", "Шей", "Шар", "Бей", "Жум", "Ише"],
                    dayOfWeek: ["Жекшемб", "Дүйшөмб", "Шейшемб", "Шаршемб", "Бейшемби", "Жума", "Ишенб"],
                },
            },
            value: "",
            rtl: !1,
            format: "Y/m/d H:i",
            formatTime: "H:i",
            formatDate: "Y/m/d",
            startDate: !1,
            step: 60,
            monthChangeSpinner: !0,
            closeOnDateSelect: !1,
            closeOnTimeSelect: !0,
            closeOnWithoutClick: !0,
            closeOnInputClick: !0,
            timepicker: !0,
            datepicker: !0,
            weeks: !1,
            defaultTime: !1,
            defaultDate: !1,
            minDate: !1,
            maxDate: !1,
            minTime: !1,
            maxTime: !1,
            disabledMinTime: !1,
            disabledMaxTime: !1,
            allowTimes: [],
            opened: !1,
            initTime: !0,
            inline: !1,
            theme: "",
            onSelectDate: function () {},
            onSelectTime: function () {},
            onChangeMonth: function () {},
            onChangeYear: function () {},
            onChangeDateTime: function () {},
            onShow: function () {},
            onClose: function () {},
            onGenerate: function () {},
            withoutCopyright: !0,
            inverseButton: !1,
            hours12: !1,
            next: "xdsoft_next",
            prev: "xdsoft_prev",
            dayOfWeekStart: 0,
            parentID: "body",
            timeHeightInTimePicker: 25,
            timepickerScrollbar: !0,
            todayButton: !0,
            prevButton: !0,
            nextButton: !0,
            defaultSelect: !0,
            scrollMonth: !0,
            scrollTime: !0,
            scrollInput: !0,
            lazyInit: !1,
            mask: !1,
            validateOnBlur: !0,
            allowBlank: !0,
            yearStart: 1950,
            yearEnd: 2050,
            monthStart: 0,
            monthEnd: 11,
            style: "",
            id: "",
            fixed: !1,
            roundTime: "round",
            className: "",
            weekends: [],
            highlightedDates: [],
            highlightedPeriods: [],
            disabledDates: [],
            disabledWeekDays: [],
            yearOffset: 0,
            beforeShowDay: null,
            enterLikeTab: !0,
            showApplyButton: !1,
        },
        a = "en";
    function n(e, t, a) {
        (this.date = e), (this.desc = t), (this.style = a);
    }
    (e.datetimepicker = {
        setLocale: function (e) {
            (a = t.i18n[e] ? e : "en"), (Date.monthNames = t.i18n[a].months), (Date.dayNames = t.i18n[a].dayOfWeek);
        },
    }),
        window.getComputedStyle ||
            (window.getComputedStyle = function (e, t) {
                return (
                    (this.el = e),
                    (this.getPropertyValue = function (t) {
                        var a = /(\-([a-z]){1})/g;
                        return (
                            "float" === t && (t = "styleFloat"),
                            a.test(t) &&
                                (t = t.replace(a, function (e, t, a) {
                                    return a.toUpperCase();
                                })),
                            e.currentStyle[t] || null
                        );
                    }),
                    this
                );
            }),
        Array.prototype.indexOf ||
            (Array.prototype.indexOf = function (e, t) {
                var a, n;
                for (a = t || 0, n = this.length; a < n; a += 1) if (this[a] === e) return a;
                return -1;
            }),
        (Date.prototype.countDaysInMonth = function () {
            return new Date(this.getFullYear(), this.getMonth() + 1, 0).getDate();
        }),
        (e.fn.xdsoftScroller = function (t) {
            return this.each(function () {
                var a,
                    n,
                    r,
                    o,
                    i,
                    s = e(this),
                    d = function (e) {
                        var t,
                            a = { x: 0, y: 0 };
                        return (
                            "touchstart" === e.type || "touchmove" === e.type || "touchend" === e.type || "touchcancel" === e.type
                                ? ((t = e.originalEvent.touches[0] || e.originalEvent.changedTouches[0]), (a.x = t.clientX), (a.y = t.clientY))
                                : ("mousedown" !== e.type && "mouseup" !== e.type && "mousemove" !== e.type && "mouseover" !== e.type && "mouseout" !== e.type && "mouseenter" !== e.type && "mouseleave" !== e.type) ||
                                  ((a.x = e.clientX), (a.y = e.clientY)),
                            a
                        );
                    },
                    u = 100,
                    l = !1,
                    f = 0,
                    c = 0,
                    h = 0,
                    m = !1,
                    g = 0,
                    p = function () {};
                "hide" !== t
                    ? (e(this).hasClass("xdsoft_scroller_box") ||
                          ((a = s.children().eq(0)),
                          (n = s[0].clientHeight),
                          (r = a[0].offsetHeight),
                          (o = e('<div class="xdsoft_scrollbar"></div>')),
                          (i = e('<div class="xdsoft_scroller"></div>')),
                          o.append(i),
                          s.addClass("xdsoft_scroller_box").append(o),
                          (p = function (e) {
                              var t = d(e).y - f + g;
                              t < 0 && (t = 0), t + i[0].offsetHeight > h && (t = h - i[0].offsetHeight), s.trigger("scroll_element.xdsoft_scroller", [u ? t / u : 0]);
                          }),
                          i
                              .on("touchstart.xdsoft_scroller mousedown.xdsoft_scroller", function (a) {
                                  n || s.trigger("resize_scroll.xdsoft_scroller", [t]),
                                      (f = d(a).y),
                                      (g = parseInt(i.css("margin-top"), 10)),
                                      (h = o[0].offsetHeight),
                                      "mousedown" === a.type
                                          ? (document && e(document.body).addClass("xdsoft_noselect"),
                                            e([document.body, window]).on("mouseup.xdsoft_scroller", function t() {
                                                e([document.body, window]).off("mouseup.xdsoft_scroller", t).off("mousemove.xdsoft_scroller", p).removeClass("xdsoft_noselect");
                                            }),
                                            e(document.body).on("mousemove.xdsoft_scroller", p))
                                          : ((m = !0), a.stopPropagation(), a.preventDefault());
                              })
                              .on("touchmove", function (e) {
                                  m && (e.preventDefault(), p(e));
                              })
                              .on("touchend touchcancel", function (e) {
                                  (m = !1), (g = 0);
                              }),
                          s
                              .on("scroll_element.xdsoft_scroller", function (e, t) {
                                  n || s.trigger("resize_scroll.xdsoft_scroller", [t, !0]),
                                      (t = t > 1 ? 1 : t < 0 || isNaN(t) ? 0 : t),
                                      i.css("margin-top", u * t),
                                      setTimeout(function () {
                                          a.css("marginTop", -parseInt((a[0].offsetHeight - n) * t, 10));
                                      }, 10);
                              })
                              .on("resize_scroll.xdsoft_scroller", function (e, t, d) {
                                  var l, f;
                                  (n = s[0].clientHeight),
                                      (r = a[0].offsetHeight),
                                      (f = (l = n / r) * o[0].offsetHeight),
                                      l > 1
                                          ? i.hide()
                                          : (i.show(),
                                            i.css("height", parseInt(f > 10 ? f : 10, 10)),
                                            (u = o[0].offsetHeight - i[0].offsetHeight),
                                            !0 !== d && s.trigger("scroll_element.xdsoft_scroller", [t || Math.abs(parseInt(a.css("marginTop"), 10)) / (r - n)]));
                              }),
                          s.on("mousewheel", function (e) {
                              var t = Math.abs(parseInt(a.css("marginTop"), 10));
                              return (t -= 20 * e.deltaY) < 0 && (t = 0), s.trigger("scroll_element.xdsoft_scroller", [t / (r - n)]), e.stopPropagation(), !1;
                          }),
                          s.on("touchstart", function (e) {
                              (l = d(e)), (c = Math.abs(parseInt(a.css("marginTop"), 10)));
                          }),
                          s.on("touchmove", function (e) {
                              if (l) {
                                  e.preventDefault();
                                  var t = d(e);
                                  s.trigger("scroll_element.xdsoft_scroller", [(c - (t.y - l.y)) / (r - n)]);
                              }
                          }),
                          s.on("touchend touchcancel", function (e) {
                              (l = !1), (c = 0);
                          })),
                      s.trigger("resize_scroll.xdsoft_scroller", [t]))
                    : s.find(".xdsoft_scrollbar").hide();
            });
        }),
        (e.fn.datetimepicker = function (r) {
            var o,
                i,
                s = 17,
                d = 13,
                u = 27,
                l = 37,
                f = 38,
                c = 39,
                h = 40,
                m = 9,
                g = 116,
                p = 65,
                y = 67,
                D = 86,
                v = 90,
                b = 89,
                x = !1,
                k = e.isPlainObject(r) || !r ? e.extend(!0, {}, t, r) : e.extend(!0, {}, t),
                T = 0;
            return (
                (o = function (t) {
                    var o,
                        i,
                        T,
                        S,
                        M,
                        O = e('<div class="xdsoft_datetimepicker xdsoft_noselect"></div>'),
                        w = e('<div class="xdsoft_copyright"><a target="_blank" href="http://xdsoft.net/jqplugins/datetimepicker/">xdsoft.net</a></div>'),
                        _ = e('<div class="xdsoft_datepicker active"></div>'),
                        W = e(
                            '<div class="xdsoft_mounthpicker"><button type="button" class="xdsoft_prev"></button><button type="button" class="xdsoft_today_button"></button><div class="xdsoft_label xdsoft_month"><span></span><i></i></div><div class="xdsoft_label xdsoft_year"><span></span><i></i></div><button type="button" class="xdsoft_next"></button></div>'
                        ),
                        F = e('<div class="xdsoft_calendar"></div>'),
                        A = e('<div class="xdsoft_timepicker active"><button type="button" class="xdsoft_prev"></button><div class="xdsoft_time_box"></div><button type="button" class="xdsoft_next"></button></div>'),
                        P = A.find(".xdsoft_time_box").eq(0),
                        C = e('<div class="xdsoft_time_variant"></div>'),
                        Y = e('<button type="button" class="xdsoft_save_selected blue-gradient-button">Save Selected</button>'),
                        j = e('<div class="xdsoft_select xdsoft_monthselect"><div></div></div>'),
                        J = e('<div class="xdsoft_select xdsoft_yearselect"><div></div></div>'),
                        z = !1,
                        H = 0;
                    function I() {
                        var e,
                            a = !1;
                        return (
                            k.startDate
                                ? (a = M.strToDate(k.startDate))
                                : (a = k.value || (t && t.val && t.val() ? t.val() : ""))
                                ? (a = M.strToDateTime(a))
                                : k.defaultDate && ((a = M.strToDateTime(k.defaultDate)), k.defaultTime && ((e = M.strtotime(k.defaultTime)), a.setHours(e.getHours()), a.setMinutes(e.getMinutes()))),
                            a && M.isValidDate(a) ? O.data("changed", !0) : (a = ""),
                            a || 0
                        );
                    }
                    k.id && O.attr("id", k.id),
                        k.style && O.attr("style", k.style),
                        k.weeks && O.addClass("xdsoft_showweeks"),
                        k.rtl && O.addClass("xdsoft_rtl"),
                        O.addClass("xdsoft_" + k.theme),
                        O.addClass(k.className),
                        W.find(".xdsoft_month span").after(j),
                        W.find(".xdsoft_year span").after(J),
                        W.find(".xdsoft_month,.xdsoft_year").on("mousedown.xdsoft", function (t) {
                            var a,
                                n,
                                r = e(this).find(".xdsoft_select").eq(0),
                                o = 0,
                                i = 0,
                                s = r.is(":visible");
                            for (
                                W.find(".xdsoft_select").hide(), M.currentTime && (o = M.currentTime[e(this).hasClass("xdsoft_month") ? "getMonth" : "getFullYear"]()), r[s ? "hide" : "show"](), a = r.find("div.xdsoft_option"), n = 0;
                                n < a.length && a.eq(n).data("value") !== o;
                                n += 1
                            )
                                i += a[0].offsetHeight;
                            return r.xdsoftScroller(i / (r.children()[0].offsetHeight - r[0].clientHeight)), t.stopPropagation(), !1;
                        }),
                        W.find(".xdsoft_select")
                            .xdsoftScroller()
                            .on("mousedown.xdsoft", function (e) {
                                e.stopPropagation(), e.preventDefault();
                            })
                            .on("mousedown.xdsoft", ".xdsoft_option", function (t) {
                                (void 0 !== M.currentTime && null !== M.currentTime) || (M.currentTime = M.now());
                                var a = M.currentTime.getFullYear();
                                M && M.currentTime && M.currentTime[e(this).parent().parent().hasClass("xdsoft_monthselect") ? "setMonth" : "setFullYear"](e(this).data("value")),
                                    e(this).parent().parent().hide(),
                                    O.trigger("xchange.xdsoft"),
                                    k.onChangeMonth && e.isFunction(k.onChangeMonth) && k.onChangeMonth.call(O, M.currentTime, O.data("input")),
                                    a !== M.currentTime.getFullYear() && e.isFunction(k.onChangeYear) && k.onChangeYear.call(O, M.currentTime, O.data("input"));
                            }),
                        (O.setOptions = function (a) {
                            var r = {},
                                o = function (e, t) {
                                    var a = e
                                        .replace(/([\[\]\/\{\}\(\)\-\.\+]{1})/g, "\\$1")
                                        .replace(/_/g, "{digit+}")
                                        .replace(/([0-9]{1})/g, "{digit$1}")
                                        .replace(/\{digit([0-9]{1})\}/g, "[0-$1_]{1}")
                                        .replace(/\{digit[\+]\}/g, "[0-9_]{1}");
                                    return new RegExp(a).test(t);
                                };
                            (k = e.extend(!0, {}, k, a)),
                                a.allowTimes && e.isArray(a.allowTimes) && a.allowTimes.length && (k.allowTimes = e.extend(!0, [], a.allowTimes)),
                                a.weekends && e.isArray(a.weekends) && a.weekends.length && (k.weekends = e.extend(!0, [], a.weekends)),
                                a.highlightedDates &&
                                    e.isArray(a.highlightedDates) &&
                                    a.highlightedDates.length &&
                                    (e.each(a.highlightedDates, function (t, a) {
                                        var o,
                                            i = e.map(a.split(","), e.trim),
                                            s = new n(Date.parseDate(i[0], k.formatDate), i[1], i[2]),
                                            d = s.date.dateFormat(k.formatDate);
                                        void 0 !== r[d] ? (o = r[d].desc) && o.length && s.desc && s.desc.length && (r[d].desc = o + "\n" + s.desc) : (r[d] = s);
                                    }),
                                    (k.highlightedDates = e.extend(!0, [], r))),
                                a.highlightedPeriods &&
                                    e.isArray(a.highlightedPeriods) &&
                                    a.highlightedPeriods.length &&
                                    ((r = e.extend(!0, [], k.highlightedDates)),
                                    e.each(a.highlightedPeriods, function (t, a) {
                                        var o, i, s, d, u, l, f;
                                        if (e.isArray(a)) (o = a[0]), (i = a[1]), (s = a[2]), (f = a[3]);
                                        else {
                                            var c = e.map(a.split(","), e.trim);
                                            (o = Date.parseDate(c[0], k.formatDate)), (i = Date.parseDate(c[1], k.formatDate)), (s = c[2]), (f = c[3]);
                                        }
                                        for (; o <= i; )
                                            (d = new n(o, s, f)),
                                                (u = o.dateFormat(k.formatDate)),
                                                o.setDate(o.getDate() + 1),
                                                void 0 !== r[u] ? (l = r[u].desc) && l.length && d.desc && d.desc.length && (r[u].desc = l + "\n" + d.desc) : (r[u] = d);
                                    }),
                                    (k.highlightedDates = e.extend(!0, [], r))),
                                a.disabledDates && e.isArray(a.disabledDates) && a.disabledDates.length && (k.disabledDates = e.extend(!0, [], a.disabledDates)),
                                a.disabledWeekDays && e.isArray(a.disabledWeekDays) && a.disabledWeekDays.length && (k.disabledWeekDays = e.extend(!0, [], a.disabledWeekDays)),
                                (!k.open && !k.opened) || k.inline || t.trigger("open.xdsoft"),
                                k.inline && ((z = !0), O.addClass("xdsoft_inline"), t.after(O).hide()),
                                k.inverseButton && ((k.next = "xdsoft_prev"), (k.prev = "xdsoft_next")),
                                k.datepicker ? _.addClass("active") : _.removeClass("active"),
                                k.timepicker ? A.addClass("active") : A.removeClass("active"),
                                k.value && (M.setCurrentTime(k.value), t && t.val && t.val(M.str)),
                                isNaN(k.dayOfWeekStart) ? (k.dayOfWeekStart = 0) : (k.dayOfWeekStart = parseInt(k.dayOfWeekStart, 10) % 7),
                                k.timepickerScrollbar || P.xdsoftScroller("hide"),
                                k.minDate && /^[\+\-](.*)$/.test(k.minDate) && (k.minDate = M.strToDateTime(k.minDate).dateFormat(k.formatDate)),
                                k.maxDate && /^[\+\-](.*)$/.test(k.maxDate) && (k.maxDate = M.strToDateTime(k.maxDate).dateFormat(k.formatDate)),
                                Y.toggle(k.showApplyButton),
                                W.find(".xdsoft_today_button").css("visibility", k.todayButton ? "visible" : "hidden"),
                                W.find("." + k.prev).css("visibility", k.prevButton ? "visible" : "hidden"),
                                W.find("." + k.next).css("visibility", k.nextButton ? "visible" : "hidden"),
                                k.mask &&
                                    (t.off("keydown.xdsoft"),
                                    !0 === k.mask && (k.mask = k.format.replace(/Y/g, "9999").replace(/F/g, "9999").replace(/m/g, "19").replace(/d/g, "39").replace(/H/g, "29").replace(/i/g, "59").replace(/s/g, "59")),
                                    "string" === e.type(k.mask) &&
                                        (o(k.mask, t.val()) || t.val(k.mask.replace(/[0-9]/g, "_")),
                                        t.on("keydown.xdsoft", function (a) {
                                            var n,
                                                r,
                                                i = this.value,
                                                T = a.which;
                                            if ((T >= 48 && T <= 57) || (T >= 96 && T <= 105) || 8 === T || 46 === T) {
                                                for (
                                                    n = (function (e) {
                                                        try {
                                                            if (document.selection && document.selection.createRange) return document.selection.createRange().getBookmark().charCodeAt(2) - 2;
                                                            if (e.setSelectionRange) return e.selectionStart;
                                                        } catch (e) {
                                                            return 0;
                                                        }
                                                    })(this),
                                                        r = 8 !== T && 46 !== T ? String.fromCharCode(96 <= T && T <= 105 ? T - 48 : T) : "_",
                                                        (8 !== T && 46 !== T) || !n || ((n -= 1), (r = "_"));
                                                    /[^0-9_]/.test(k.mask.substr(n, 1)) && n < k.mask.length && n > 0;

                                                )
                                                    n += 8 === T || 46 === T ? -1 : 1;
                                                if (((i = i.substr(0, n) + r + i.substr(n + 1)), "" === e.trim(i))) i = k.mask.replace(/[0-9]/g, "_");
                                                else if (n === k.mask.length) return a.preventDefault(), !1;
                                                for (n += 8 === T || 46 === T ? 0 : 1; /[^0-9_]/.test(k.mask.substr(n, 1)) && n < k.mask.length && n > 0; ) n += 8 === T || 46 === T ? -1 : 1;
                                                o(k.mask, i)
                                                    ? ((this.value = i),
                                                      (function (e, t) {
                                                          if (!(e = "string" == typeof e || e instanceof String ? document.getElementById(e) : e)) return !1;
                                                          if (e.createTextRange) {
                                                              var a = e.createTextRange();
                                                              return a.collapse(!0), a.moveEnd("character", t), a.moveStart("character", t), a.select(), !0;
                                                          }
                                                          !!e.setSelectionRange && e.setSelectionRange(t, t);
                                                      })(this, n))
                                                    : "" === e.trim(i)
                                                    ? (this.value = k.mask.replace(/[0-9]/g, "_"))
                                                    : t.trigger("error_input.xdsoft");
                                            } else if ((-1 !== [p, y, D, v, b].indexOf(T) && x) || -1 !== [u, f, h, l, c, g, s, m, d].indexOf(T)) return !0;
                                            return a.preventDefault(), !1;
                                        }))),
                                k.validateOnBlur &&
                                    t.off("blur.xdsoft").on("blur.xdsoft", function () {
                                        if (k.allowBlank && !e.trim(e(this).val()).length) e(this).val(null), O.data("xdsoft_datetime").empty();
                                        else if (Date.parseDate(e(this).val(), k.format)) O.data("xdsoft_datetime").setCurrentTime(e(this).val());
                                        else {
                                            var t = +[e(this).val()[0], e(this).val()[1]].join(""),
                                                a = +[e(this).val()[2], e(this).val()[3]].join("");
                                            !k.datepicker && k.timepicker && t >= 0 && t < 24 && a >= 0 && a < 60
                                                ? e(this).val(
                                                      [t, a]
                                                          .map(function (e) {
                                                              return e > 9 ? e : "0" + e;
                                                          })
                                                          .join(":")
                                                  )
                                                : e(this).val(M.now().dateFormat(k.format)),
                                                O.data("xdsoft_datetime").setCurrentTime(e(this).val());
                                        }
                                        O.trigger("changedatetime.xdsoft");
                                    }),
                                (k.dayOfWeekStartPrev = 0 === k.dayOfWeekStart ? 6 : k.dayOfWeekStart - 1),
                                O.trigger("xchange.xdsoft").trigger("afterOpen.xdsoft");
                        }),
                        O.data("options", k).on("mousedown.xdsoft", function (e) {
                            return e.stopPropagation(), e.preventDefault(), J.hide(), j.hide(), !1;
                        }),
                        P.append(C),
                        P.xdsoftScroller(),
                        O.on("afterOpen.xdsoft", function () {
                            P.xdsoftScroller();
                        }),
                        O.append(_).append(A),
                        !0 !== k.withoutCopyright && O.append(w),
                        _.append(W).append(F).append(Y),
                        e(k.parentID).append(O),
                        (M = new (function () {
                            var t = this;
                            (t.now = function (e) {
                                var a,
                                    n,
                                    r = new Date();
                                return (
                                    !e && k.defaultDate && ((a = t.strToDateTime(k.defaultDate)), r.setFullYear(a.getFullYear()), r.setMonth(a.getMonth()), r.setDate(a.getDate())),
                                    k.yearOffset && r.setFullYear(r.getFullYear() + k.yearOffset),
                                    !e && k.defaultTime && ((n = t.strtotime(k.defaultTime)), r.setHours(n.getHours()), r.setMinutes(n.getMinutes())),
                                    r
                                );
                            }),
                                (t.isValidDate = function (e) {
                                    return "[object Date]" === Object.prototype.toString.call(e) && !isNaN(e.getTime());
                                }),
                                (t.setCurrentTime = function (e) {
                                    (t.currentTime = "string" == typeof e ? t.strToDateTime(e) : t.isValidDate(e) ? e : t.now()), O.trigger("xchange.xdsoft");
                                }),
                                (t.empty = function () {
                                    t.currentTime = null;
                                }),
                                (t.getCurrentTime = function (e) {
                                    return t.currentTime;
                                }),
                                (t.nextMonth = function () {
                                    (void 0 !== t.currentTime && null !== t.currentTime) || (t.currentTime = t.now());
                                    var a,
                                        n = t.currentTime.getMonth() + 1;
                                    return (
                                        12 === n && (t.currentTime.setFullYear(t.currentTime.getFullYear() + 1), (n = 0)),
                                        (a = t.currentTime.getFullYear()),
                                        t.currentTime.setDate(Math.min(new Date(t.currentTime.getFullYear(), n + 1, 0).getDate(), t.currentTime.getDate())),
                                        t.currentTime.setMonth(n),
                                        k.onChangeMonth && e.isFunction(k.onChangeMonth) && k.onChangeMonth.call(O, M.currentTime, O.data("input")),
                                        a !== t.currentTime.getFullYear() && e.isFunction(k.onChangeYear) && k.onChangeYear.call(O, M.currentTime, O.data("input")),
                                        O.trigger("xchange.xdsoft"),
                                        n
                                    );
                                }),
                                (t.prevMonth = function () {
                                    (void 0 !== t.currentTime && null !== t.currentTime) || (t.currentTime = t.now());
                                    var a = t.currentTime.getMonth() - 1;
                                    return (
                                        -1 === a && (t.currentTime.setFullYear(t.currentTime.getFullYear() - 1), (a = 11)),
                                        t.currentTime.setDate(Math.min(new Date(t.currentTime.getFullYear(), a + 1, 0).getDate(), t.currentTime.getDate())),
                                        t.currentTime.setMonth(a),
                                        k.onChangeMonth && e.isFunction(k.onChangeMonth) && k.onChangeMonth.call(O, M.currentTime, O.data("input")),
                                        O.trigger("xchange.xdsoft"),
                                        a
                                    );
                                }),
                                (t.getWeekOfYear = function (e) {
                                    var t = new Date(e.getFullYear(), 0, 1);
                                    return Math.ceil(((e - t) / 864e5 + t.getDay() + 1) / 7);
                                }),
                                (t.strToDateTime = function (e) {
                                    var a,
                                        n,
                                        r = [];
                                    return e && e instanceof Date && t.isValidDate(e)
                                        ? e
                                        : ((r = /^(\+|\-)(.*)$/.exec(e)) && (r[2] = Date.parseDate(r[2], k.formatDate)),
                                          r && r[2] ? ((a = r[2].getTime() - 6e4 * r[2].getTimezoneOffset()), (n = new Date(t.now(!0).getTime() + parseInt(r[1] + "1", 10) * a))) : (n = e ? Date.parseDate(e, k.format) : t.now()),
                                          t.isValidDate(n) || (n = t.now()),
                                          n);
                                }),
                                (t.strToDate = function (e) {
                                    if (e && e instanceof Date && t.isValidDate(e)) return e;
                                    var a = e ? Date.parseDate(e, k.formatDate) : t.now(!0);
                                    return t.isValidDate(a) || (a = t.now(!0)), a;
                                }),
                                (t.strtotime = function (e) {
                                    if (e && e instanceof Date && t.isValidDate(e)) return e;
                                    var a = e ? Date.parseDate(e, k.formatTime) : t.now(!0);
                                    return t.isValidDate(a) || (a = t.now(!0)), a;
                                }),
                                (t.str = function () {
                                    return t.currentTime.dateFormat(k.format);
                                }),
                                (t.currentTime = this.now());
                        })()),
                        Y.on("click", function (e) {
                            e.preventDefault(), O.data("changed", !0), M.setCurrentTime(I()), t.val(M.str()), O.trigger("close.xdsoft");
                        }),
                        W.find(".xdsoft_today_button")
                            .on("mousedown.xdsoft", function () {
                                O.data("changed", !0), M.setCurrentTime(0), O.trigger("afterOpen.xdsoft");
                            })
                            .on("dblclick.xdsoft", function () {
                                var e,
                                    a,
                                    n = M.getCurrentTime();
                                (n = new Date(n.getFullYear(), n.getMonth(), n.getDate())),
                                    (e = M.strToDate(k.minDate)),
                                    n < (e = new Date(e.getFullYear(), e.getMonth(), e.getDate())) ||
                                        ((a = M.strToDate(k.maxDate)), n > (a = new Date(a.getFullYear(), a.getMonth(), a.getDate())) || (t.val(M.str()), t.trigger("change"), O.trigger("close.xdsoft")));
                            }),
                        W.find(".xdsoft_prev,.xdsoft_next").on("mousedown.xdsoft", function () {
                            var t = e(this),
                                a = 0,
                                n = !1;
                            !(function e(r) {
                                t.hasClass(k.next) ? M.nextMonth() : t.hasClass(k.prev) && M.prevMonth(), k.monthChangeSpinner && (n || (a = setTimeout(e, r || 100)));
                            })(500),
                                e([document.body, window]).on("mouseup.xdsoft", function t() {
                                    clearTimeout(a), (n = !0), e([document.body, window]).off("mouseup.xdsoft", t);
                                });
                        }),
                        A.find(".xdsoft_prev,.xdsoft_next").on("mousedown.xdsoft", function () {
                            var t = e(this),
                                a = 0,
                                n = !1,
                                r = 110;
                            !(function e(o) {
                                var i = P[0].clientHeight,
                                    s = C[0].offsetHeight,
                                    d = Math.abs(parseInt(C.css("marginTop"), 10));
                                t.hasClass(k.next) && s - i - k.timeHeightInTimePicker >= d
                                    ? C.css("marginTop", "-" + (d + k.timeHeightInTimePicker) + "px")
                                    : t.hasClass(k.prev) && d - k.timeHeightInTimePicker >= 0 && C.css("marginTop", "-" + (d - k.timeHeightInTimePicker) + "px"),
                                    P.trigger("scroll_element.xdsoft_scroller", [Math.abs(parseInt(C.css("marginTop"), 10) / (s - i))]),
                                    (r = r > 10 ? 10 : r - 10),
                                    n || (a = setTimeout(e, o || r));
                            })(500),
                                e([document.body, window]).on("mouseup.xdsoft", function t() {
                                    clearTimeout(a), (n = !0), e([document.body, window]).off("mouseup.xdsoft", t);
                                });
                        }),
                        (o = 0),
                        O.on("xchange.xdsoft", function (t) {
                            clearTimeout(o),
                                (o = setTimeout(function () {
                                    (void 0 !== M.currentTime && null !== M.currentTime) || (M.currentTime = M.now());
                                    for (
                                        var t, n, o, i, s, d, u, l, f, c, h = "", m = new Date(M.currentTime.getFullYear(), M.currentTime.getMonth(), 1, 12, 0, 0), g = 0, p = M.now(), y = !1, D = !1, v = [], b = !0, x = "";
                                        m.getDay() !== k.dayOfWeekStart;

                                    )
                                        m.setDate(m.getDate() - 1);
                                    for (h += "<table><thead><tr>", k.weeks && (h += "<th></th>"), t = 0; t < 7; t += 1) h += "<th>" + k.i18n[a].dayOfWeekShort[(t + k.dayOfWeekStart) % 7] + "</th>";
                                    for (
                                        h += "</tr></thead>",
                                            h += "<tbody>",
                                            !1 !== k.maxDate && ((y = M.strToDate(k.maxDate)), (y = new Date(y.getFullYear(), y.getMonth(), y.getDate(), 23, 59, 59, 999))),
                                            !1 !== k.minDate && ((D = M.strToDate(k.minDate)), (D = new Date(D.getFullYear(), D.getMonth(), D.getDate())));
                                        g < M.currentTime.countDaysInMonth() || m.getDay() !== k.dayOfWeekStart || M.currentTime.getMonth() === m.getMonth();

                                    )
                                        (v = []),
                                            (g += 1),
                                            (o = m.getDay()),
                                            (i = m.getDate()),
                                            (s = m.getFullYear()),
                                            (d = m.getMonth()),
                                            (u = M.getWeekOfYear(m)),
                                            (c = ""),
                                            v.push("xdsoft_date"),
                                            (l = k.beforeShowDay && e.isFunction(k.beforeShowDay.call) ? k.beforeShowDay.call(O, m) : null),
                                            (!1 !== y && m > y) || (!1 !== D && m < D) || (l && !1 === l[0])
                                                ? v.push("xdsoft_disabled")
                                                : -1 !== k.disabledDates.indexOf(m.dateFormat(k.formatDate))
                                                ? v.push("xdsoft_disabled")
                                                : -1 !== k.disabledWeekDays.indexOf(o) && v.push("xdsoft_disabled"),
                                            l && "" !== l[1] && v.push(l[1]),
                                            M.currentTime.getMonth() !== d && v.push("xdsoft_other_month"),
                                            (k.defaultSelect || O.data("changed")) && M.currentTime.dateFormat(k.formatDate) === m.dateFormat(k.formatDate) && v.push("xdsoft_current"),
                                            p.dateFormat(k.formatDate) === m.dateFormat(k.formatDate) && v.push("xdsoft_today"),
                                            (0 !== m.getDay() && 6 !== m.getDay() && -1 === k.weekends.indexOf(m.dateFormat(k.formatDate))) || v.push("xdsoft_weekend"),
                                            void 0 !== k.highlightedDates[m.dateFormat(k.formatDate)] &&
                                                ((n = k.highlightedDates[m.dateFormat(k.formatDate)]), v.push(void 0 === n.style ? "xdsoft_highlighted_default" : n.style), (c = void 0 === n.desc ? "" : n.desc)),
                                            k.beforeShowDay && e.isFunction(k.beforeShowDay) && v.push(k.beforeShowDay(m)),
                                            b && ((h += "<tr>"), (b = !1), k.weeks && (h += "<th>" + u + "</th>")),
                                            (h +=
                                                '<td data-date="' +
                                                i +
                                                '" data-month="' +
                                                d +
                                                '" data-year="' +
                                                s +
                                                '" class="xdsoft_date xdsoft_day_of_week' +
                                                m.getDay() +
                                                " " +
                                                v.join(" ") +
                                                '" title="' +
                                                c +
                                                '"><div>' +
                                                i +
                                                "</div></td>"),
                                            m.getDay() === k.dayOfWeekStartPrev && ((h += "</tr>"), (b = !0)),
                                            m.setDate(i + 1);
                                    if (
                                        ((h += "</tbody></table>"),
                                        F.html(h),
                                        W.find(".xdsoft_label span").eq(0).text(k.i18n[a].months[M.currentTime.getMonth()]),
                                        W.find(".xdsoft_label span").eq(1).text(M.currentTime.getFullYear()),
                                        (x = ""),
                                        "",
                                        (d = ""),
                                        (f = function (t, a) {
                                            var n,
                                                r,
                                                o = M.now(),
                                                i = k.allowTimes && e.isArray(k.allowTimes) && k.allowTimes.length;
                                            o.setHours(t),
                                                (t = parseInt(o.getHours(), 10)),
                                                o.setMinutes(a),
                                                (a = parseInt(o.getMinutes(), 10)),
                                                (n = new Date(M.currentTime)).setHours(t),
                                                n.setMinutes(a),
                                                (v = []),
                                                ((!1 !== k.minDateTime && k.minDateTime > n) || (!1 !== k.maxTime && M.strtotime(k.maxTime).getTime() < o.getTime()) || (!1 !== k.minTime && M.strtotime(k.minTime).getTime() > o.getTime())) &&
                                                    v.push("xdsoft_disabled"),
                                                ((!1 !== k.minDateTime && k.minDateTime > n) ||
                                                    (!1 !== k.disabledMinTime && o.getTime() > M.strtotime(k.disabledMinTime).getTime() && !1 !== k.disabledMaxTime && o.getTime() < M.strtotime(k.disabledMaxTime).getTime())) &&
                                                    v.push("xdsoft_disabled"),
                                                (r = new Date(M.currentTime)).setHours(parseInt(M.currentTime.getHours(), 10)),
                                                i || r.setMinutes(Math[k.roundTime](M.currentTime.getMinutes() / k.step) * k.step),
                                                (k.initTime || k.defaultSelect || O.data("changed")) &&
                                                    r.getHours() === parseInt(t, 10) &&
                                                    ((!i && k.step > 59) || r.getMinutes() === parseInt(a, 10)) &&
                                                    (k.defaultSelect || O.data("changed") ? v.push("xdsoft_current") : k.initTime && v.push("xdsoft_init_time")),
                                                parseInt(p.getHours(), 10) === parseInt(t, 10) && parseInt(p.getMinutes(), 10) === parseInt(a, 10) && v.push("xdsoft_today"),
                                                (x += '<div class="xdsoft_time ' + v.join(" ") + '" data-hour="' + t + '" data-minute="' + a + '">' + o.dateFormat(k.formatTime) + "</div>");
                                        }),
                                        k.allowTimes && e.isArray(k.allowTimes) && k.allowTimes.length)
                                    )
                                        for (g = 0; g < k.allowTimes.length; g += 1) f(M.strtotime(k.allowTimes[g]).getHours(), (d = M.strtotime(k.allowTimes[g]).getMinutes()));
                                    else for (g = 0, t = 0; g < (k.hours12 ? 12 : 24); g += 1) for (t = 0; t < 60; t += k.step) f((g < 10 ? "0" : "") + g, (d = (t < 10 ? "0" : "") + t));
                                    for (C.html(x), r = "", g = 0, g = parseInt(k.yearStart, 10) + k.yearOffset; g <= parseInt(k.yearEnd, 10) + k.yearOffset; g += 1)
                                        r += '<div class="xdsoft_option ' + (M.currentTime.getFullYear() === g ? "xdsoft_current" : "") + '" data-value="' + g + '">' + g + "</div>";
                                    for (J.children().eq(0).html(r), g = parseInt(k.monthStart, 10), r = ""; g <= parseInt(k.monthEnd, 10); g += 1)
                                        r += '<div class="xdsoft_option ' + (M.currentTime.getMonth() === g ? "xdsoft_current" : "") + '" data-value="' + g + '">' + k.i18n[a].months[g] + "</div>";
                                    j.children().eq(0).html(r), e(O).trigger("generate.xdsoft");
                                }, 10)),
                                t.stopPropagation();
                        }).on("afterOpen.xdsoft", function () {
                            var e, t, a, n;
                            k.timepicker &&
                                (C.find(".xdsoft_current").length ? (e = ".xdsoft_current") : C.find(".xdsoft_init_time").length && (e = ".xdsoft_init_time"),
                                e
                                    ? ((t = P[0].clientHeight), (a = C[0].offsetHeight) - t < (n = C.find(e).index() * k.timeHeightInTimePicker + 1) && (n = a - t), P.trigger("scroll_element.xdsoft_scroller", [parseInt(n, 10) / (a - t)]))
                                    : P.trigger("scroll_element.xdsoft_scroller", [0]));
                        }),
                        (i = 0),
                        F.on("click.xdsoft", "td", function (a) {
                            a.stopPropagation(), (i += 1);
                            var n = e(this),
                                r = M.currentTime;
                            if ((null == r && ((M.currentTime = M.now()), (r = M.currentTime)), n.hasClass("xdsoft_disabled"))) return !1;
                            r.setDate(1),
                                r.setFullYear(n.data("year")),
                                r.setMonth(n.data("month")),
                                r.setDate(n.data("date")),
                                O.trigger("select.xdsoft", [r]),
                                t.val(M.str()),
                                k.onSelectDate && e.isFunction(k.onSelectDate) && k.onSelectDate.call(O, M.currentTime, O.data("input"), a),
                                O.data("changed", !0),
                                O.trigger("xchange.xdsoft"),
                                O.trigger("changedatetime.xdsoft"),
                                (i > 1 || !0 === k.closeOnDateSelect || (!1 === k.closeOnDateSelect && !k.timepicker)) && !k.inline && O.trigger("close.xdsoft"),
                                setTimeout(function () {
                                    i = 0;
                                }, 200);
                        }),
                        C.on("click.xdsoft", "div", function (t) {
                            t.stopPropagation();
                            var a = e(this),
                                n = M.currentTime;
                            if ((null == n && ((M.currentTime = M.now()), (n = M.currentTime)), a.hasClass("xdsoft_disabled"))) return !1;
                            n.setHours(a.data("hour")),
                                n.setMinutes(a.data("minute")),
                                O.trigger("select.xdsoft", [n]),
                                O.data("input").val(M.str()),
                                k.onSelectTime && e.isFunction(k.onSelectTime) && k.onSelectTime.call(O, M.currentTime, O.data("input"), t),
                                O.data("changed", !0),
                                O.trigger("xchange.xdsoft"),
                                O.trigger("changedatetime.xdsoft"),
                                !0 !== k.inline && !0 === k.closeOnTimeSelect && O.trigger("close.xdsoft");
                        }),
                        _.on("mousewheel.xdsoft", function (e) {
                            return !k.scrollMonth || (e.deltaY < 0 ? M.nextMonth() : M.prevMonth(), !1);
                        }),
                        t.on("mousewheel.xdsoft", function (e) {
                            return (
                                !k.scrollInput ||
                                (!k.datepicker && k.timepicker
                                    ? ((T = C.find(".xdsoft_current").length ? C.find(".xdsoft_current").eq(0).index() : 0) + e.deltaY >= 0 && T + e.deltaY < C.children().length && (T += e.deltaY),
                                      C.children().eq(T).length && C.children().eq(T).trigger("mousedown"),
                                      !1)
                                    : k.datepicker && !k.timepicker
                                    ? (_.trigger(e, [e.deltaY, e.deltaX, e.deltaY]), t.val && t.val(M.str()), O.trigger("changedatetime.xdsoft"), !1)
                                    : void 0)
                            );
                        }),
                        O.on("changedatetime.xdsoft", function (t) {
                            if (k.onChangeDateTime && e.isFunction(k.onChangeDateTime)) {
                                var a = O.data("input");
                                k.onChangeDateTime.call(O, M.currentTime, a, t), delete k.value, a.trigger("change");
                            }
                        })
                            .on("generate.xdsoft", function () {
                                k.onGenerate && e.isFunction(k.onGenerate) && k.onGenerate.call(O, M.currentTime, O.data("input")), z && (O.trigger("afterOpen.xdsoft"), (z = !1));
                            })
                            .on("click.xdsoft", function (e) {
                                e.stopPropagation();
                            }),
                        (T = 0),
                        (S = function () {
                            var t,
                                a = O.data("input").offset(),
                                n = a.top + O.data("input")[0].offsetHeight - 1,
                                r = a.left,
                                o = "absolute";
                            "rtl" == O.data("input").parent().css("direction") && (r -= O.outerWidth() - O.data("input").outerWidth()),
                                k.fixed
                                    ? ((n -= e(window).scrollTop()), (r -= e(window).scrollLeft()), (o = "fixed"))
                                    : (n + O[0].offsetHeight > e(window).height() + e(window).scrollTop() && (n = a.top - O[0].offsetHeight + 1),
                                      n < 0 && (n = 0),
                                      r + O[0].offsetWidth > e(window).width() && (r = e(window).width() - O[0].offsetWidth)),
                                (t = O[0]);
                            do {
                                if (((t = t.parentNode), "relative" === window.getComputedStyle(t).getPropertyValue("position") && e(window).width() >= t.offsetWidth)) {
                                    r -= (e(window).width() - t.offsetWidth) / 2;
                                    break;
                                }
                            } while ("HTML" !== t.nodeName);
                            O.css({ left: r, top: n, position: o });
                        }),
                        O.on("open.xdsoft", function (t) {
                            var a = !0;
                            k.onShow && e.isFunction(k.onShow) && (a = k.onShow.call(O, M.currentTime, O.data("input"), t)),
                                !1 !== a &&
                                    (O.show(),
                                    S(),
                                    e(window).off("resize.xdsoft", S).on("resize.xdsoft", S),
                                    k.closeOnWithoutClick &&
                                        e([document.body, window]).on("mousedown.xdsoft", function t() {
                                            O.trigger("close.xdsoft"), e([document.body, window]).off("mousedown.xdsoft", t);
                                        }));
                        })
                            .on("close.xdsoft", function (t) {
                                var a = !0;
                                W.find(".xdsoft_month,.xdsoft_year").find(".xdsoft_select").hide(),
                                    k.onClose && e.isFunction(k.onClose) && (a = k.onClose.call(O, M.currentTime, O.data("input"), t)),
                                    !1 === a || k.opened || k.inline || O.hide(),
                                    t.stopPropagation();
                            })
                            .on("toggle.xdsoft", function (e) {
                                O.is(":visible") ? O.trigger("close.xdsoft") : O.trigger("open.xdsoft");
                            })
                            .data("input", t),
                        (H = 0),
                        O.data("xdsoft_datetime", M),
                        O.setOptions(k),
                        M.setCurrentTime(I()),
                        t
                            .data("xdsoft_datetimepicker", O)
                            .on("open.xdsoft focusin.xdsoft mousedown.xdsoft", function (e) {
                                t.is(":disabled") ||
                                    (t.data("xdsoft_datetimepicker").is(":visible") && k.closeOnInputClick) ||
                                    (clearTimeout(H),
                                    (H = setTimeout(function () {
                                        t.is(":disabled") || ((z = !0), M.setCurrentTime(I()), O.trigger("open.xdsoft"));
                                    }, 100)));
                            })
                            .on("keydown.xdsoft", function (t) {
                                this.value;
                                var a,
                                    n = t.which;
                                return -1 !== [d].indexOf(n) && k.enterLikeTab
                                    ? ((a = e("input:visible,textarea:visible")), O.trigger("close.xdsoft"), a.eq(a.index(this) + 1).focus(), !1)
                                    : -1 !== [m].indexOf(n)
                                    ? (O.trigger("close.xdsoft"), !0)
                                    : void 0;
                            });
                }),
                (i = function (t) {
                    var a = t.data("xdsoft_datetimepicker");
                    a &&
                        (a.data("xdsoft_datetime", null),
                        a.remove(),
                        t.data("xdsoft_datetimepicker", null).off(".xdsoft"),
                        e(window).off("resize.xdsoft"),
                        e([window, document.body]).off("mousedown.xdsoft"),
                        t.unmousewheel && t.unmousewheel());
                }),
                e(document)
                    .off("keydown.xdsoftctrl keyup.xdsoftctrl")
                    .on("keydown.xdsoftctrl", function (e) {
                        e.keyCode === s && (x = !0);
                    })
                    .on("keyup.xdsoftctrl", function (e) {
                        e.keyCode === s && (x = !1);
                    }),
                this.each(function () {
                    var t,
                        a = e(this).data("xdsoft_datetimepicker");
                    if (a) {
                        if ("string" === e.type(r))
                            switch (r) {
                                case "show":
                                    e(this).select().focus(), a.trigger("open.xdsoft");
                                    break;
                                case "hide":
                                    a.trigger("close.xdsoft");
                                    break;
                                case "toggle":
                                    a.trigger("toggle.xdsoft");
                                    break;
                                case "destroy":
                                    i(e(this));
                                    break;
                                case "reset":
                                    (this.value = this.defaultValue),
                                        (this.value && a.data("xdsoft_datetime").isValidDate(Date.parseDate(this.value, k.format))) || a.data("changed", !1),
                                        a.data("xdsoft_datetime").setCurrentTime(this.value);
                                    break;
                                case "validate":
                                    a.data("input").trigger("blur.xdsoft");
                            }
                        else a.setOptions(r);
                        return 0;
                    }
                    "string" !== e.type(r) &&
                        (!k.lazyInit || k.open || k.inline
                            ? o(e(this))
                            : (t = e(this)).on("open.xdsoft focusin.xdsoft mousedown.xdsoft", function e(a) {
                                  t.is(":disabled") ||
                                      t.data("xdsoft_datetimepicker") ||
                                      (clearTimeout(T),
                                      (T = setTimeout(function () {
                                          t.data("xdsoft_datetimepicker") || o(t), t.off("open.xdsoft focusin.xdsoft mousedown.xdsoft", e).trigger("open.xdsoft");
                                      }, 100)));
                              }));
                })
            );
        }),
        (e.fn.datetimepicker.defaults = t);
}),
    (function (e) {
        "function" == typeof define && define.amd ? define(["jquery"], e) : "object" == typeof exports ? (module.exports = e) : e(jQuery);
    })(function (e) {
        var t,
            a,
            n = ["wheel", "mousewheel", "DOMMouseScroll", "MozMousePixelScroll"],
            r = "onwheel" in document || document.documentMode >= 9 ? ["wheel"] : ["mousewheel", "DomMouseScroll", "MozMousePixelScroll"],
            o = Array.prototype.slice;
        if (e.event.fixHooks) for (var i = n.length; i; ) e.event.fixHooks[n[--i]] = e.event.mouseHooks;
        var s = (e.event.special.mousewheel = {
            version: "3.1.12",
            setup: function () {
                if (this.addEventListener) for (var t = r.length; t; ) this.addEventListener(r[--t], d, !1);
                else this.onmousewheel = d;
                e.data(this, "mousewheel-line-height", s.getLineHeight(this)), e.data(this, "mousewheel-page-height", s.getPageHeight(this));
            },
            teardown: function () {
                if (this.removeEventListener) for (var t = r.length; t; ) this.removeEventListener(r[--t], d, !1);
                else this.onmousewheel = null;
                e.removeData(this, "mousewheel-line-height"), e.removeData(this, "mousewheel-page-height");
            },
            getLineHeight: function (t) {
                var a = e(t),
                    n = a["offsetParent" in e.fn ? "offsetParent" : "parent"]();
                return n.length || (n = e("body")), parseInt(n.css("fontSize"), 10) || parseInt(a.css("fontSize"), 10) || 16;
            },
            getPageHeight: function (t) {
                return e(t).height();
            },
            settings: { adjustOldDeltas: !0, normalizeOffset: !0 },
        });
        function d(n) {
            var r,
                i = n || window.event,
                d = o.call(arguments, 1),
                f = 0,
                c = 0,
                h = 0,
                m = 0,
                g = 0;
            if (
                (((n = e.event.fix(i)).type = "mousewheel"),
                "detail" in i && (h = -1 * i.detail),
                "wheelDelta" in i && (h = i.wheelDelta),
                "wheelDeltaY" in i && (h = i.wheelDeltaY),
                "wheelDeltaX" in i && (c = -1 * i.wheelDeltaX),
                "axis" in i && i.axis === i.HORIZONTAL_AXIS && ((c = -1 * h), (h = 0)),
                (f = 0 === h ? c : h),
                "deltaY" in i && (f = h = -1 * i.deltaY),
                "deltaX" in i && ((c = i.deltaX), 0 === h && (f = -1 * c)),
                0 !== h || 0 !== c)
            ) {
                if (1 === i.deltaMode) {
                    var p = e.data(this, "mousewheel-line-height");
                    (f *= p), (h *= p), (c *= p);
                } else if (2 === i.deltaMode) {
                    var y = e.data(this, "mousewheel-page-height");
                    (f *= y), (h *= y), (c *= y);
                }
                if (
                    ((r = Math.max(Math.abs(h), Math.abs(c))),
                    (!a || r < a) && ((a = r), l(i, r) && (a /= 40)),
                    l(i, r) && ((f /= 40), (c /= 40), (h /= 40)),
                    (f = Math[f >= 1 ? "floor" : "ceil"](f / a)),
                    (c = Math[c >= 1 ? "floor" : "ceil"](c / a)),
                    (h = Math[h >= 1 ? "floor" : "ceil"](h / a)),
                    s.settings.normalizeOffset && this.getBoundingClientRect)
                ) {
                    var D = this.getBoundingClientRect();
                    (m = n.clientX - D.left), (g = n.clientY - D.top);
                }
                return (
                    (n.deltaX = c),
                    (n.deltaY = h),
                    (n.deltaFactor = a),
                    (n.offsetX = m),
                    (n.offsetY = g),
                    (n.deltaMode = 0),
                    d.unshift(n, f, c, h),
                    t && clearTimeout(t),
                    (t = setTimeout(u, 200)),
                    (e.event.dispatch || e.event.handle).apply(this, d)
                );
            }
        }
        function u() {
            a = null;
        }
        function l(e, t) {
            return s.settings.adjustOldDeltas && "mousewheel" === e.type && t % 120 == 0;
        }
        e.fn.extend({
            mousewheel: function (e) {
                return e ? this.bind("mousewheel", e) : this.trigger("mousewheel");
            },
            unmousewheel: function (e) {
                return this.unbind("mousewheel", e);
            },
        });
    }),
    (function (e) {
        "function" == typeof define && define.amd ? define([], e) : "object" == typeof exports ? (module.exports = e) : e();
    })(function () {
        "use strict";
        var e = {},
            t = [],
            a = {},
            n = {
                d: function (e) {
                    return i(e.getDate(), 2, "0");
                },
                D: function (e) {
                    return Date.dayNames[e.getDay()].substring(0, 3);
                },
                j: function (e) {
                    return e.getDate();
                },
                l: function (e) {
                    return Date.dayNames[e.getDay()];
                },
                S: function (e) {
                    return e.getSuffix();
                },
                w: function (e) {
                    return e.getDay();
                },
                z: function (e) {
                    return e.getDayOfYear();
                },
                W: function (e) {
                    return e.getWeekOfYear();
                },
                F: function (e) {
                    return Date.monthNames[e.getMonth()];
                },
                m: function (e) {
                    return i(e.getMonth() + 1, 2, "0");
                },
                M: function (e) {
                    return Date.monthNames[e.getMonth()].substring(0, 3);
                },
                n: function (e) {
                    return e.getMonth() + 1;
                },
                t: function (e) {
                    return e.getDaysInMonth();
                },
                L: function (e) {
                    return e.isLeapYear() ? 1 : 0;
                },
                Y: function (e) {
                    return e.getFullYear();
                },
                y: function (e) {
                    return ("" + e.getFullYear()).substring(2, 4);
                },
                a: function (e) {
                    return e.getHours() < 12 ? "am" : "pm";
                },
                A: function (e) {
                    return e.getHours() < 12 ? "AM" : "PM";
                },
                g: function (e) {
                    return e.getHours() % 12 ? e.getHours() % 12 : 12;
                },
                G: function (e) {
                    return e.getHours();
                },
                h: function (e) {
                    return i(e.getHours() % 12 ? e.getHours() % 12 : 12, 2, "0");
                },
                H: function (e) {
                    return i(e.getHours(), 2, "0");
                },
                i: function (e) {
                    return i(e.getMinutes(), 2, "0");
                },
                s: function (e) {
                    return i(e.getSeconds(), 2, "0");
                },
                O: function (e) {
                    return e.getGMTOffset();
                },
                T: function (e) {
                    return e.getTimezone();
                },
                Z: function (e) {
                    return -60 * e.getTimezoneOffset();
                },
            };
        function r(e, t) {
            switch (e) {
                case "D":
                    return { g: 0, s: "(?:Sun|Mon|Tue|Wed|Thu|Fri|Sat)" };
                case "j":
                case "d":
                    return {
                        g: 1,
                        a: function (e) {
                            e.d = parseInt(e[t], 10);
                        },
                        s: "(\\d{1,2})",
                    };
                case "l":
                    return { g: 0, s: "(?:" + Date.dayNames.join("|") + ")" };
                case "S":
                    return { g: 0, s: "(?:st|nd|rd|th)" };
                case "w":
                    return { g: 0, s: "\\d" };
                case "z":
                    return { g: 0, s: "(?:\\d{1,3})" };
                case "W":
                    return { g: 0, s: "(?:\\d{2})" };
                case "F":
                    return {
                        g: 1,
                        a: function (e) {
                            e.m = parseInt(Date.monthNumbers[e[t].substring(0, 3)], 10);
                        },
                        s: "(" + Date.monthNames.join("|") + ")",
                    };
                case "M":
                    return {
                        g: 1,
                        a: function (e) {
                            e.m = parseInt(Date.monthNumbers[e[t]], 10);
                        },
                        s: "(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)",
                    };
                case "n":
                case "m":
                    return {
                        g: 1,
                        a: function (e) {
                            e.m = parseInt(e[t], 10) - 1;
                        },
                        s: "(\\d{1,2})",
                    };
                case "t":
                    return { g: 0, s: "\\d{1,2}" };
                case "L":
                    return { g: 0, s: "(?:1|0)" };
                case "Y":
                    return {
                        g: 1,
                        a: function (e) {
                            e.y = parseInt(e[t], 10);
                        },
                        s: "(\\d{4})",
                    };
                case "y":
                    return {
                        g: 1,
                        a: function (e) {
                            var a = parseInt(e[t], 10);
                            e.y = a > Date.y2kYear ? 1900 + a : 2e3 + a;
                        },
                        s: "(\\d{1,2})",
                    };
                case "a":
                    return {
                        g: 1,
                        a: function (e) {
                            "am" === e[t] ? 12 == e.h && (e.h = 0) : e.h < 12 && (e.h += 12);
                        },
                        s: "(am|pm)",
                    };
                case "A":
                    return {
                        g: 1,
                        a: function (e) {
                            "AM" === e[t] ? 12 == e.h && (e.h = 0) : e.h < 12 && (e.h += 12);
                        },
                        s: "(AM|PM)",
                    };
                case "g":
                case "G":
                case "h":
                case "H":
                    return {
                        g: 1,
                        a: function (e) {
                            e.h = parseInt(e[t], 10);
                        },
                        s: "(\\d{1,2})",
                    };
                case "i":
                    return {
                        g: 1,
                        a: function (e) {
                            e.i = parseInt(e[t], 10);
                        },
                        s: "(\\d{2})",
                    };
                case "s":
                    return {
                        g: 1,
                        a: function (e) {
                            e.s = parseInt(e[t], 10);
                        },
                        s: "(\\d{2})",
                    };
                case "O":
                    return { g: 0, s: "[+-]\\d{4}" };
                case "T":
                    return { g: 0, s: "[A-Z]{3}" };
                case "Z":
                    return { g: 0, s: "[+-]\\d{1,5}" };
                default:
                    return { g: 0, s: o(e) };
            }
        }
        function o(e) {
            return e.replace(/('|\\)/g, "\\$1");
        }
        function i(e, t, a) {
            var n = "" + e;
            for (a = "" + a || " "; n.length < t; ) n = a + n;
            return n;
        }
        (Date.prototype.dateFormat = function (e) {
            return (
                a[e] ||
                    (function (e) {
                        for (var t = [], r = !1, i = "", s = 0; s < e.length; ++s) (i = e.charAt(s)), r || "\\" !== i ? (r ? ((r = !1), t.push(o(i))) : t.push(n[i] || o(i))) : (r = !0);
                        a[e] = (function (e) {
                            return function (t) {
                                for (var a = [], n = 0, r = e.length; n < r; n++) a.push("string" == typeof e[n] ? e[n] : e[n](t));
                                return a.join("");
                            };
                        })(t);
                    })(e),
                a[e](this)
            );
        }),
            (Date.parseDate = function (a, n) {
                return (
                    e[n] ||
                        (function (a) {
                            for (var n, i = t.length, s = 1, d = "", u = !1, l = "", f = [], c = 0; c < a.length; ++c)
                                (l = a.charAt(c)), u || "\\" !== l ? (u ? ((u = !1), (d += o(l))) : ((n = r(l, s)), (s += n.g), (d += n.s), n.g && n.a && f.push(n.a))) : (u = !0);
                            (t[i] = new RegExp("^" + d + "$")),
                                (e[a] = (function (e, a, n) {
                                    return function (e) {
                                        var r = new Date(),
                                            o = e.match(t[a]);
                                        if (o && o.length > 0) {
                                            (o.y = r.getFullYear()), (o.m = r.getMonth()), (o.d = r.getDate()), (o.h = -1), (o.i = -1), (o.s = -1);
                                            for (var i = 0, s = n.length; i < s; i++) n[i](o);
                                            if (o.y > 0 && o.m >= 0 && o.d > 0 && o.h >= 0 && o.i >= 0 && o.s >= 0) return new Date(o.y, o.m, o.d, o.h, o.i, o.s);
                                            if (o.y > 0 && o.m >= 0 && o.d > 0 && o.h >= 0 && o.i >= 0) return new Date(o.y, o.m, o.d, o.h, o.i);
                                            if (o.y > 0 && o.m >= 0 && o.d > 0 && o.h >= 0) return new Date(o.y, o.m, o.d, o.h);
                                            if (o.y > 0 && o.m >= 0 && o.d > 0) return new Date(o.y, o.m, o.d);
                                            if (o.y > 0 && o.m >= 0) return new Date(o.y, o.m);
                                            if (o.y > 0) return new Date(o.y);
                                        }
                                        return null;
                                    };
                                })(0, i, f));
                        })(n),
                    e[n](a)
                );
            }),
            (Date.prototype.getTimezone = function () {
                return this.toString()
                    .replace(/^.*? ([A-Z]{3}) [0-9]{4}.*$/, "$1")
                    .replace(/^.*?\(([A-Z])[a-z]+ ([A-Z])[a-z]+ ([A-Z])[a-z]+\)$/, "$1$2$3");
            }),
            (Date.prototype.getGMTOffset = function () {
                return (this.getTimezoneOffset() > 0 ? "-" : "+") + i(Math.floor(this.getTimezoneOffset() / 60), 2, "0") + i(this.getTimezoneOffset() % 60, 2, "0");
            }),
            (Date.prototype.getDayOfYear = function () {
                var e = 0;
                Date.daysInMonth[1] = this.isLeapYear() ? 29 : 28;
                for (var t = 0; t < this.getMonth(); ++t) e += Date.daysInMonth[t];
                return e + this.getDate() - 1;
            }),
            (Date.prototype.getWeekOfYear = function () {
                return i((this.getDayOfYear() + (4 - this.getDay()) - (7 - new Date(this.getFullYear(), 0, 1).getDay() + 4)) / 7 + 1, 2, "0");
            }),
            (Date.prototype.isLeapYear = function () {
                var e = this.getFullYear();
                return !(0 != (3 & e) || !(e % 100 || (e % 400 == 0 && e)));
            }),
            (Date.prototype.getFirstDayOfMonth = function () {
                var e = (this.getDay() - (this.getDate() - 1)) % 7;
                return e < 0 ? e + 7 : e;
            }),
            (Date.prototype.getLastDayOfMonth = function () {
                var e = (this.getDay() + (Date.daysInMonth[this.getMonth()] - this.getDate())) % 7;
                return e < 0 ? e + 7 : e;
            }),
            (Date.prototype.getDaysInMonth = function () {
                return (Date.daysInMonth[1] = this.isLeapYear() ? 29 : 28), Date.daysInMonth[this.getMonth()];
            }),
            (Date.prototype.getSuffix = function () {
                switch (this.getDate()) {
                    case 1:
                    case 21:
                    case 31:
                        return "st";
                    case 2:
                    case 22:
                        return "nd";
                    case 3:
                    case 23:
                        return "rd";
                    default:
                        return "th";
                }
            }),
            (Date.daysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31]),
            (Date.monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"]),
            (Date.dayNames = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]),
            (Date.y2kYear = 50),
            (Date.monthNumbers = { Jan: 0, Feb: 1, Mar: 2, Apr: 3, May: 4, Jun: 5, Jul: 6, Aug: 7, Sep: 8, Oct: 9, Nov: 10, Dec: 11 }),
            (Date.patterns = {
                ISO8601LongPattern: "Y-m-d H:i:s",
                ISO8601ShortPattern: "Y-m-d",
                ShortDatePattern: "n/j/Y",
                LongDatePattern: "l, F d, Y",
                FullDateTimePattern: "l, F d, Y g:i:s A",
                MonthDayPattern: "F d",
                ShortTimePattern: "g:i A",
                LongTimePattern: "g:i:s A",
                SortableDateTimePattern: "Y-m-d\\TH:i:s",
                UniversalSortableDateTimePattern: "Y-m-d H:i:sO",
                YearMonthPattern: "F, Y",
            });
    });
