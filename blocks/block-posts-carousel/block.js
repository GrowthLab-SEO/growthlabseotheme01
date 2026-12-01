if (!window.loadSplide) {
  window.loadSplide = (callback) => {
    if (typeof Splide !== "undefined") return callback();
    if (window.__splideLoading) {
      window.__splideCallbacks = window.__splideCallbacks || [];
      window.__splideCallbacks.push(callback);
      return;
    }
    window.__splideLoading = true;
    // Keep callbacks left pending by a failed attempt so they run once Splide loads
    window.__splideCallbacks = window.__splideCallbacks || [];
    window.__splideCallbacks.push(callback);
    // On failure, reset the loading flag so a later call can retry
    const fail = (message) => {
      console.error(message);
      window.__splideLoading = false;
    };
    if (!window.splideData || !window.splideData.url) {
      fail("Splide data not available");
      return;
    }
    const script = document.createElement("script");
    script.src = splideData.url;
    script.onload = () => {
      const checkSplide = (attempts = 0) => {
        if (typeof Splide !== "undefined") {
          window.__splideCallbacks.forEach((fn) => fn());
          window.__splideCallbacks = [];
          return;
        }
        if (attempts < 10) {
          setTimeout(() => checkSplide(attempts + 1), 100);
        } else {
          fail("Splide failed to load after retries");
        }
      };
      checkSplide();
    };
    script.onerror = () => {
      script.remove();
      fail("Failed to load Splide script");
    };
    document.head.appendChild(script);
  };
}

(() => {
  let postsCarousels = document.querySelectorAll(".posts-carousel__carousel");

  if (postsCarousels.length > 0) {
    postsCarousels.forEach((carousel) => {
      let carouselType = carousel.dataset.type;
      let splideElement = carousel.querySelector(".splide");

      if (splideElement) {
        const inSidebar = !!splideElement.closest(".sidebar");

        let perPageTablet = inSidebar
          ? 1
          : carouselType === "case-result" ||
              carouselType === "testimonial" ||
              carouselType === "post"
            ? 2
            : 3;

        let perPageLdpi = inSidebar
          ? 1
          : carouselType === "case-result"
            ? 3
            : carouselType === "testimonial" || carouselType === "post"
              ? 2
              : 4;

        // "Items Per Slide" (data-per-page, 1-8): items from the ldpi breakpoint up, and the most shown on tablets.
        // Without it, the carousel keeps the counts of its type. Sidebars keep one item.
        const perPageField = parseInt(splideElement.dataset.perPage, 10) || 0;
        if (perPageField) {
          perPageTablet = Math.min(perPageTablet, perPageField);
          if (!inSidebar) perPageLdpi = perPageField;
        }

        loadSplide(() => {
          new Splide(splideElement, {
            type: "loop",
            perPage: 1,
            perMove: 1,
            arrows: true,
            pagination: false,
            accessibility: true,
            slideFocus: false,
            mediaQuery: "min",
            breakpoints: {
              [window.themeBreakpoints?.tablet ?? 768]: {
                perPage: perPageTablet,
              },
              [window.themeBreakpoints?.ldpi ?? 1024]: {
                perPage: perPageLdpi,
              },
            },
          }).mount();
        });
      }
    });
  }
})();
