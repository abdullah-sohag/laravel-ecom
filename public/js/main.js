window.addEventListener("load", () => {
    let theme = localStorage.getItem("theme");
    let body = document.querySelector("body");

    if (theme) {
        body.classList.remove("theme");

        if (theme == "light") {
            body.classList.add("lightThem");
        } else if (theme == "dark") {
            body.classList.add("darkThem");
        }
    }
});

// const toTop = document.querySelector("#toTop");
// window.onscroll = () => {
//     if (window.scrollY >= 150) {
//         if (toTop.classList.contains("d-hide")) {
//             toTop.classList.remove("d-hide");
//         }
//     } else {
//         if (!toTop.classList.contains("d-hide")) {
//             toTop.classList.add("d-hide");
//         }
//     }
// };

function setTheme() {
    let isDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
    let body = document.querySelector("body");
    let bodyClsss = body.classList;
    let activeLight = bodyClsss.contains("lightThem");
    let activeDark = bodyClsss.contains("darkThem");

    if (!activeLight && !activeDark) {
        if (isDark) {
            body.classList.add("lightThem");
            localStorage.setItem("theme", "light");
        } else {
            body.classList.add("darkThem");
            localStorage.setItem("theme", "dark");
        }
        body.classList.remove("theme");
    } else if (activeLight) {
        body.classList.remove("lightThem");
        body.classList.add("darkThem");
        localStorage.setItem("theme", "dark");
    } else if (activeDark) {
        body.classList.remove("darkThem");
        body.classList.add("lightThem");
        localStorage.setItem("theme", "light");
    }
}

function profileMenu(e) {
    // console.log(e)
    // e.target.preventDefault();
    //  stopPropagation()
    let profileOptions = document.querySelector("#profileOptions");
    let navbarNav = document.querySelector("#navbarNav");
    let notifyOption = document.querySelector("#notifyOption");

    e.classList.toggle("icon_vx");
    profileOptions.classList.toggle("d-hide");
    if (navbarNav.classList.contains("show")) {
        navbarNav.classList.remove("show");
    } else if (!notifyOption.classList.contains("d-hide")) {
        notifyOption.classList.add("d-hide");
    }
}

function notifyOption(e) {
    let notifyOption = document.querySelector("#notifyOption");
    let profileOptions = document.querySelector("#profileOptions");
    let navbarNav = document.querySelector("#navbarNav");

    e.classList.toggle("icon_vx");
    notifyOption.classList.toggle("d-hide");
    if (!profileOptions.classList.contains("d-hide")) {
        profileOptions.classList.add("d-hide");
    } else if (navbarNav.classList.contains("show")) {
        navbarNav.classList.remove("show");
    }
}

function headerMenu() {
    let profileOptions = document.querySelector("#profileOptions");
    let notifyOption = document.querySelector("#notifyOption");
    if (!profileOptions.classList.contains("d-hide")) {
        profileOptions.classList.add("d-hide");
    } else if (!notifyOption.classList.contains("d-hide")) {
        notifyOption.classList.add("d-hide");
    }
}

const s3_acordation = document.querySelectorAll(".s3-acordiation");

for (const e of s3_acordation) {
    e.addEventListener("click", (f) => {
        s3_acordation.forEach((g) =>
            g.classList.remove("s3-acordiation-active"),
        );
        e.classList.add("s3-acordiation-active");
    });
}


// sweet alart
function sweetAlart(titleText, text, icon) {
    Swal.fire({
        title: `${titleText}`,
        text: `${text}`,
        icon: `${icon}`,
    });
}
// -/ sweet alart


// dashboard

function sidebarTaoggle() {
    let sidebar = document.querySelector("#sidebar");
    let contents = document.querySelector("#contents");
    sidebar.classList.toggle("d-hide");
    contents.classList.toggle("col-9");
    contents.classList.toggle("col-md-8");
    contents.classList.toggle("col-lg-9");
}

function showHide(e) {
    let item = document.querySelector(`#${e}`);
    item.classList.toggle("d-hide");
}

// -/ dashboard

// shop

        function showItem(e) {
                    e.parentElement.parentElement.children[1].classList.toggle(
                      "filters_items_hide",
                    );
                    e.childNodes[1].classList.toggle("d-hide");
                    e.childNodes[3].classList.toggle("d-hide");
                  }

// -/ shop


// quill

// -/ quill


