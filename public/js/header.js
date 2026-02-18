
        function uplayerEvent(e) {
          e.classList.add("d-hide");
          document.querySelector("#cartContent").classList.add("d-hide");
          document.querySelector("#searchBox").classList.add("d-hide");
          document.querySelector("#main_menu").classList.add("d-hide");
        }
        function mainMenu() {
          document.querySelector("#main_menu").classList.toggle("d-hide");
          document.querySelector("#focusLayer").classList.toggle("d-hide");
          menuRefresh();
        }
        function childMenu(e) {
          e.parentElement.children[1].classList.remove("d-hide");
        }

        function parentMenu(e) {
          e.parentElement.classList.add("d-hide");
        }
        function menuRefresh() {
          document
            .querySelectorAll(".label_2_menu")
            .forEach((e) => e.classList.add("d-hide"));
        }
        function searchBox() {
          document.querySelector("#searchBox").classList.toggle("d-hide");
          document.querySelector("#focusLayer").classList.toggle("d-hide");
        }

        function cartContents() {
          document.querySelector("#cartContent").classList.toggle("d-hide");
          document.querySelector("#focusLayer").classList.toggle("d-hide");
        }
    