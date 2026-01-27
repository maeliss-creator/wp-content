/*
*
* SI UN ELEMENT EST DANS LE VIEWPORT
*
*/
function isInViewPort(element) {
    var bounding_element = element.getBoundingClientRect();
    if (
        bounding_element.top >= 0 &&
        bounding_element.top <= (window.innerHeight || document.documentElement.clientHeight)
    ) {
        return true;
    } else {
        return false;
    }
}

/* SLIDE UP */
let slideUp = (target, duration = 500) => {

    target.style.transitionProperty = 'height, margin, padding';
    target.style.transitionDuration = duration + 'ms';
    const computed = getComputedStyle(target);
    if (computed.boxSizing === "border-box") {
        target.style.height = target.offsetHeight + 'px';
    } else {
        const pt = parseFloat(computed.paddingTop);
        const pb = parseFloat(computed.paddingBottom);
        const bt = parseFloat(computed.borderTopWidth);
        const bb = parseFloat(computed.borderBottomWidth);
        target.style.height = target.offsetHeight - pt - pb - bt - bb + 'px';
    }
    target.offsetHeight;
    target.style.overflow = 'hidden';
    target.style.height = 0;
    target.style.paddingTop = 0;
    target.style.paddingBottom = 0;
    target.style.marginTop = 0;
    target.style.marginBottom = 0;
    window.setTimeout(() => {
        target.style.display = 'none';
        target.style.removeProperty('height');
        target.style.removeProperty('padding-top');
        target.style.removeProperty('padding-bottom');
        target.style.removeProperty('margin-top');
        target.style.removeProperty('margin-bottom');
        target.style.removeProperty('overflow');
        target.style.removeProperty('transition-duration');
        target.style.removeProperty('transition-property');
        //alert("!");
    }, duration);
}

/* SLIDE DOWN */
let slideDown = (target, duration = 500) => {

    target.style.removeProperty('display');
    let display = window.getComputedStyle(target).display;
    if (display === 'none') display = 'block';
    target.style.display = display;
    let height = target.offsetHeight;
    target.style.overflow = 'hidden';
    target.style.height = 0;
    target.style.paddingTop = 0;
    target.style.paddingBottom = 0;
    target.style.marginTop = 0;
    target.style.marginBottom = 0;
    target.offsetHeight;
    target.style.boxSizing = 'border-box';
    target.style.transitionProperty = "height, margin, padding";
    target.style.transitionDuration = duration + 'ms';
    target.style.height = height + 'px';
    target.style.removeProperty('padding-top');
    target.style.removeProperty('padding-bottom');
    target.style.removeProperty('margin-top');
    target.style.removeProperty('margin-bottom');
    window.setTimeout(() => {
        target.style.removeProperty('height');
        target.style.removeProperty('overflow');
        target.style.removeProperty('transition-duration');
        target.style.removeProperty('transition-property');
    }, duration);
}

/* TOOGLE */
var slideToggle = (target, duration = 500) => {
    if (window.getComputedStyle(target).display === 'none') {
        return slideDown(target, duration);
    } else {
        return slideUp(target, duration);
    }
}

/*
*
* FADEIN / FADEOUT
*
*/
function fadeIn(el) {
    el.style.opacity = 0;
    el.style.display = 'block';
    var last = +new Date();
    var fadein = function () {
        el.style.opacity = +el.style.opacity + (new Date() - last) / 300;
        last = +new Date();
        if (+el.style.opacity < 1) {
            (window.requestAnimationFrame && requestAnimationFrame(fadein)) || setTimeout(fadein, 16);
        }
    };
    fadein();
}
function fadeOut(el) {
    el.style.opacity = 1;
    var last = +new Date();
    var fadeout = function () {
        el.style.opacity = el.style.opacity - (new Date() - last) / 300;
        last = +new Date();
        if (el.style.opacity > 0) {
            (window.requestAnimationFrame && requestAnimationFrame(fadeout)) || setTimeout(fadeout, 16);
        } else {
            el.style.display = 'none';
        }
    };
    fadeout();
}




/*
*
* FILTRE
*
*/
window.addEventListener('DOMContentLoaded', (event) => {
    var loader = document.getElementById('loader');
    var container = document.getElementById('container_post');
    document.querySelectorAll("#filter_tax a").forEach(el => {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelectorAll("#filter_tax .active")[0].classList.remove("active");
            el.classList.add("active");
            loader.style.display = 'block';
            let cat = el.getAttribute('data-cat');
            let taxonomy = el.getAttribute('data-tax');
            let post_type = el.getAttribute('data-posttype');
            let posts_per_page = el.getAttribute('posts-per-page');
            let _data = {
                action: 'filtre',
                cat: cat,
                taxonomy: taxonomy,
                post_type: post_type,
                posts_per_page: posts_per_page,
            };
            document.querySelectorAll(".single").forEach(el => {
                el.style.filter = "grayscale(100%)";
            })
            fetch(ajaxurl, {
                method: 'POST',
                body: (new URLSearchParams(_data)).toString(),
                headers: {
                    'Content-type': 'application/x-www-form-urlencoded'
                }
            })
                .then(function (response) {
                    loader.style.display = 'none';
                    if (response.ok) {
                        response.text().then(function (response) {
                            container.innerHTML = '';
                            container.innerHTML += response;
                        });
                    } else {
                        container.innerHTML = '<p> Une erreur est survenue, veuillez recharger la page</p>';
                    }
                    setTimeout(() => {
                        var loadmore = document.getElementById('loadmore');
                        console.log(loadmore);
                        if (loadmore) {
                            loadmore.addEventListener('click', function (e) {
                                loadMore();
                            });
                        }
                    }, 100);

                })
        });
    });
});



/*
*
* LOADMORE
*
*/
var loadmore = document.getElementById('loadmore');
if (loadmore) {
    loadmore.addEventListener('click', function (e) {
        loadMore();
    });
}
function loadMore() {
    // nécessaire pour le loadmore apres un filtre (loadmore généré par l'ajax) 
    var loadmore = document.getElementById('loadmore');
    let loader = document.getElementById('loader');
    let container = document.getElementById('list');
    let post_count = loadmore.getAttribute('post-count');
    let data_tax = loadmore.getAttribute('data-tax');
    let offset = loadmore.getAttribute('data-offset');
    let post_type = loadmore.getAttribute('data-posttype');
    let posts_per_page = loadmore.getAttribute('posts-per-page');
    let post_not_in = loadmore.getAttribute('data-post_not_in');
    let cat = loadmore.getAttribute('data-cat');
    let _data = {
        action: 'loadmore',
        data_tax: data_tax,
        posts_per_page: posts_per_page,
        post_type: post_type,
        post_not_in: post_not_in,
        offset: offset,
        cat: cat,
    };
    loader.style.display = 'block';
    loadmore.style.display = "none";
    fetch(ajaxurl, {
        method: 'POST',
        body: (new URLSearchParams(_data)).toString(),
        headers: {
            'Content-type': 'application/x-www-form-urlencoded'
        }
    })
        .then(function (response) {
            loader.style.display = 'none';
            offset = Number(offset) + Number(posts_per_page);
            if (response.ok) {
                response.text().then(function (response) {
                    container.innerHTML += response;
                    loadmore.setAttribute("data-offset", offset);
                    // loadmore.setAttribute('data-posts', allIDs);
                    let allIDs = "";
                    let post_count_load = 0;
                    if (offset < post_count) {
                        loadmore.style.display = "block";
                    }
                    console.log(offset);
                    console.log(post_count);
                });
            } else {
                container.append(('<p> Une erreur est survenue, veuillez recharger la page</p>'))
            }
        })
}



/*
*
* FORMULAIRES
*
*/

function isEmail(email) {
    var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    return regex.test(email);
}

//On récupère tous les formulaires avec la class form_welko
let allForms = [...document.querySelectorAll('.form_welko')];
//On vérifie que le tableau existe et n'est pas vide
if (allForms && allForms.length != 0) {
    allForms.forEach((form) => {
        let checkboxes = [...form.querySelectorAll('input[type=checkbox]')];
        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('click', (ev) => {
                if (checkbox.hasAttribute('checked')) {
                    checkbox.removeAttribute('checked')
                } else {
                    checkbox.setAttribute('checked', '')
                }
            })
        })
        //On récupère le bouton submit du formulaire pour lancer la validation de formulaire
        form.querySelector('.submit').addEventListener('click', (e) => {
            e.preventDefault();
            validate_form(form);
        })
    });
}

//Fonction de retour d'erreur
function formError(item, errorMessage) {
    let itemWrapper = item.parentNode;
    itemWrapper.classList.add('error');
    itemWrapper.querySelector('.message_required').textContent = errorMessage;
}

// Fonction de validation du formulaire
function validate_form(form) {
    let condition = false;
    let errorMessage = '';
    const current_form = form;
    const inputs_required = [...current_form.querySelectorAll('[required]')];
    // console.log(inputs_required);
    if (inputs_required && inputs_required.length > 0) {
        inputs_required.forEach((item) => {
            if (item.parentNode.classList.contains('error')) {
                item.parentNode.classList.remove('error');
            }
            if (item.value == '') {
                errorMessage = 'Veuillez renseigner ce champs.';
                formError(item, errorMessage);
                condition = true;
            } else if (item.type == 'email') {
                if (!isEmail(item.value)) {
                    errorMessage = 'Veuillez renseigner un email valide.';
                    formError(item, errorMessage);
                    condition = true;
                }
            } else if (item.type == 'checkbox') {
                if (!item.checked) {
                    errorMessage = 'Veuillez accepter nos conditions.'
                    formError(item, errorMessage);
                    condition = true;
                }
            }
        });
    }

    if (condition) {
        const topPosition = current_form.getBoundingClientRect().top + window.scrollY;
        window.scrollTo({
            top: topPosition - 200,
            behavior: 'smooth'
        });
    } else {
        onSubmit(form);
    }
}

function onSubmit(form) {
    let formData = new FormData(form);
    formData.append('action', 'formulaire');
    fetch(ajaxurl, {
        method: 'POST',
        body: (new URLSearchParams(formData)).toString(),
        headers: {
            'Content-type': 'application/x-www-form-urlencoded'
        }
    })
        .then(function (response) {
            if (response.ok) {
                response.text().then(function (response) {
                    form.querySelector('#form_done').style.display = "flex";
                    form.querySelector('.submit').setAttribute('disabled', '');
                });
            } else {
                form.querySelector('#form_fail').style.display = "flex";
            }
        })

}

document.addEventListener('DOMContentLoaded', function () {
    const menu = document.getElementById('menu');
    const btn_menu = document.getElementById('burger');

    if (menu && btn_menu) {
        btn_menu.addEventListener('click', function () {
            menu.classList.toggle('opened');
            slideToggle(menu);
        });
    }

    const slider = document.getElementById('slider-equipements');
    if (slider) {
        new Swiper(slider, {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    }
})