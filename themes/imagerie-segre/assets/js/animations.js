function scroll_animate(moving_object,parent) {
    if (typeof height == 'undefined') { var height = $(parent).height() }
    if (typeof position == 'undefined') { var position = $(parent).offset().top }
    if (typeof scroll_on == 'undefined') { var scroll_on = position - $(window).height() }
    if (typeof scroll_off == 'undefined') { var scroll_off = scroll_on + height + $(window).height() }
    $(window).scroll(function (event) {
        var scroll = $(window).scrollTop(); if (scroll_on <= scroll && scroll <= scroll_off) {
            $(moving_object).each(function () {
                pourcentage = (scroll - scroll_on) / ((scroll - scroll_on) + ((scroll_off - scroll_on) - (scroll - scroll_on))); deplacement = $(this).attr('data-scroll-delta'); if (typeof deplacement == 'undefined') { console.log("Il faut mettre l'attribut 'data-scroll-delta' à l'élément qui doit bouger") }
                scroll_mouv = pourcentage * deplacement; $(this).css('transform', 'translate3d(0,' + scroll_mouv + 'px,0)'); $(this).css('transition', 'transform 350ms ease-in-out')
            })
        }
    })
}

/* Exemple

JQUERY

 $(function() {
    moving_object = $('.scroll');
    parent = $('.parent');
    scroll_animate(moving_object, parent);
})
On a un objet en absolute -> <img data-scroll-delta="20" class="scroll" src="" alt="">
data-scroll-delta -> déplacement en px (peut être négatif)à la fin du scroll.
Le déplacement se fait lorsque le scroll est enffectué dans la div parente (parent)
*/


function drawing_svg(el, scroll) {
    var position = el.getBoundingClientRect();
    var datastrokeDashoffset = el.getAttribute('data-dashoffset');
    var datastrokeDasharray = el.getAttribute('data-dasharray');
    var dataoffset = el.getAttribute('data-offset');
    if (typeof dataoffset !== 'undefined') {
        positioninitiale = position.top;
        position = position.top + parseInt(dataoffset);
    } else {
        position = position.top;
        positioninitiale = position;
    }
    console.log('position ' + position);
    console.log('scroll ' + scroll);
    if (position < scroll) {
        if (typeof datastrokeDashoffset !== 'undefined') {
            el.style.strokeDashoffset = datastrokeDashoffset;
        }
        if (typeof datastrokeDasharray !== 'undefined') {
            el.style.datastrokeDasharray = datastrokeDasharray;
        }
    } else if (positioninitiale > scroll) {
        el.style.strokeDashoffset = "";
        el.style.datastrokeDasharray = "";
    }
}

function animate_svg(element) {
    var svg = document.getElementById(element);
    if (!svg) {
        var svg = document.getElementsByClassName(element);
    }

    window.addEventListener("scroll", (event) => {
        let scroll = this.scrollY;
        if (typeof svg == "object") {
            Array.prototype.forEach.call(svg, function (el) {
                drawing_svg(el, scroll)
            });
        } else {
            drawing_svg(svg, scroll);
        }
    });
}

/* Exemple

JS VANILLA

animate_svg('svg'); -> class ou id
<svg class="svg" id="corner" data-offset="200" data-dashoffset="300" width="62" height="62" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M61 62L61 1L5.33279e-06 0.999995" stroke="#E4003A" />
</svg>
data offset -> si précisé, l'animation se déclenche tant de pixel apres l'apparition de l'élément.

il faut fixer le stroke-dashoffset et stroke-dasharray en css (valeur de départ), la valeur de fin d'animation est conditionnée par les attributs data-dashoffset et/ou data-dasharray.
*/