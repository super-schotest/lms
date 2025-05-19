require(['jquery'], function ($) {

    //Auto closer
    //this will automatically closes the side bar if clicked outside the sidebar
    $('html').on('click', '.sidebar-close-area', function (e) {
        e.stopPropagation();

        let list = e.target.classList;
        console.log(e);
        console.log(list);
        if (!list.contains('.sidebar-container')) {
            $('.animate-menu-left').removeClass('animate-menu-open');
            $('.sidebar-close-area').removeClass('show');
        }
    });

    //Sidebar Toggle

    $('.toggle-sidebar').click(function (e) {
        e.stopPropagation();

        $('.animate-menu-left').toggleClass('animate-menu-open');
        $('.sidebar-close-area').toggleClass('show');
        // $('body').toggleClass('sidebar-opened');
    });

    //Submenu toggle

    $.sidebarMenu = function (menu) {
        let animationSpeed = 300;
        let subMenuSelector = '.sidebar-submenu';

        $(menu).on('click', 'li a', function (e) {
            let $this = $(this);
            let checkElement = $this.next();

            if (checkElement.is(subMenuSelector) && checkElement.is(':visible')) {
                checkElement.slideUp(animationSpeed, function () {
                    checkElement.removeClass('menu-open');
                });
                checkElement.parent("li").removeClass("active");
            }

            //If the menu is not visible
            else if ((checkElement.is(subMenuSelector)) && (!checkElement.is(':visible'))) {
                //Get the parent menu
                let parent = $this.parents('ul').first();
                //Close all open menus within the parent
                let ul = parent.find('ul:visible').slideUp(animationSpeed);
                //Remove the menu-open class from the parent
                ul.removeClass('menu-open');
                //Get the parent li
                let parent_li = $this.parent("li");

                //Open the target menu and add the menu-open class
                checkElement.slideDown(animationSpeed, function () {
                    //Add the class active to the parent li
                    checkElement.addClass('menu-open');
                    parent.find('li.active').removeClass('active');
                    parent_li.addClass('active');
                });
            }
            //if this isn't a link, prevent the page from being redirected
            if (checkElement.is(subMenuSelector)) {
                e.preventDefault();
            }
        });
    }

    $.sidebarMenu($('.sidebar-menu'));
});
