jQuery(document).ready(function ($) {
  const $menuToggle = $(".menu-toggle");
  const $mainNav = $(".main-navigation");
  const $menuLinks = $(".main-navigation ul li");

  let isOpen = false;

  function openMenu() {
    $mainNav.addClass("toggled");
    $menuToggle.attr("aria-expanded", "true");

    gsap.to(".main-navigation ul", { opacity: 1, duration: 0.3 });
    gsap.fromTo(
      $menuLinks.toArray(),
      { opacity: 0, y: 20 },
      { opacity: 1, y: 0, duration: 0.5, stagger: 0.15, ease: "power2.out" }
    );

    isOpen = true;
  }

  function closeMenu() {
    gsap.to($menuLinks.toArray(), { opacity: 0, y: 20, duration: 0.3, stagger: 0.1 });
    gsap.to(".main-navigation ul", { opacity: 0, duration: 0.3, delay: 0.2 });

    setTimeout(() => {
      $mainNav.removeClass("toggled");
      $menuToggle.attr("aria-expanded", "false");
    }, 500);

    isOpen = false;
  }

  $menuToggle.on("click", function () {
    isOpen ? closeMenu() : openMenu();
  });

  $menuLinks.on("click", function () {
    if (isOpen) {
      closeMenu();
    }
  });
});
