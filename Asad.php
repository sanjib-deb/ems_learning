<script>
(function () {
  'use strict';

  /* =========================================================
     UME CART - FINAL HOME PAGE LAYOUT
     ========================================================= */

  const STYLE_ID = 'umecart-final-v3-style';
  const CATEGORY_ID = 'umecart-final-category';
  const MEGA_ID = 'umecart-final-mega';
  const NEW_GRID_CLASS = 'umecart-final-new-grid';
  const PRODUCT_CLASS = 'umecart-final-product';


  /* =========================================================
     BASIC HELPERS
     ========================================================= */

  function getAll(selector, root = document) {
    return Array.from(root.querySelectorAll(selector));
  }


  function findHeading(text) {

    return getAll(
      'h1,h2,h3,h4,h5,h6'
    ).find(el =>
      el.textContent
        .trim()
        .toLowerCase() === text.toLowerCase()
    );
  }


  function findHeroImage() {

    return getAll('img').find(img => {

      const r =
        img.getBoundingClientRect();

      return (
        r.width >= 300 &&
        r.height >= 100 &&
        r.width / r.height >= 1.4
      );

    });
  }


  /* =========================================================
     GLOBAL CSS
     ========================================================= */

  function addStyles() {

    if (
      document.getElementById(STYLE_ID)
    ) return;


    const style =
      document.createElement('style');

    style.id =
      STYLE_ID;


    style.textContent = `

    /* =====================================================
       SHOP BY CATEGORY
       ===================================================== */

    #${CATEGORY_ID} {

      width:100%;

      background:#fff;

      padding:18px 12px 22px;

      box-sizing:border-box;
    }


    #${CATEGORY_ID} .uc-category-title {

      text-align:center;

      font-size:22px;

      font-weight:700;

      margin:0 0 16px;

      color:#222;
    }


    #${CATEGORY_ID}
    .uc-category-title span {

      color:#e52b25;
    }


    #${CATEGORY_ID}
    .uc-category-grid {

      width:100%;

      max-width:1200px;

      margin:0 auto;

      display:grid;

      grid-template-columns:
        repeat(7,minmax(0,1fr));

      gap:10px;
    }


    #${CATEGORY_ID}
    .uc-category-card {

      width:100%;

      min-width:0;

      min-height:105px;

      padding:8px 5px;

      background:#fff;

      border:1px solid #eeeeee;

      border-radius:10px;

      display:flex;

      flex-direction:column;

      align-items:center;

      justify-content:center;

      text-align:center;

      color:#222;

      text-decoration:none;

      font-size:11px;

      font-weight:600;

      line-height:1.2;

      box-sizing:border-box;

      box-shadow:
        0 2px 8px rgba(0,0,0,.05);
    }


    #${CATEGORY_ID}
    .uc-category-icon {

      width:50px;

      height:50px;

      display:flex;

      align-items:center;

      justify-content:center;

      background:#fff8df;

      border-radius:9px;

      font-size:27px;

      margin-bottom:7px;
    }



    /* =====================================================
       MEGA DISCOUNT SHOP
       ===================================================== */

    #${MEGA_ID} {

      width:100%;

      max-width:1200px;

      margin:26px auto;

      padding:0 12px;

      box-sizing:border-box;
    }


    #${MEGA_ID} .uc-mega-title {
  display:flex;
  align-items:center;
  justify-content:center;
  gap:7px;
  margin-bottom:15px;
  text-align:center;
}


    #${MEGA_ID}
    .uc-mega-title h2 {

      margin:0;

      font-size:22px;

      font-weight:700;

      text-transform:uppercase;

      color:#111;
    }


    #${MEGA_ID}
    .uc-mega-grid {

      width:100%;

      display:grid;

      grid-template-columns:
        repeat(4,minmax(0,1fr));

      gap:12px;
    }


    #${MEGA_ID}
    .uc-offer {

      width:100%;

      min-width:0;

      min-height:145px;

      padding:16px;

      border-radius:11px;

      display:flex;

      align-items:center;

      justify-content:space-between;

      box-sizing:border-box;

      text-decoration:none;

      color:#111;

      overflow:hidden;
    }


    #${MEGA_ID}
    .uc-offer h3 {

      margin:0 0 7px;

      font-size:16px;

      line-height:1.2;
    }


    #${MEGA_ID}
    .uc-offer p {

      margin:0 0 12px;

      font-size:12px;

      font-weight:700;
    }


    #${MEGA_ID}
    .uc-offer span {

      display:inline-block;

      background:#ed1c24;

      color:#fff;

      padding:8px 10px;

      border-radius:5px;

      font-size:10px;

      font-weight:700;
    }


    #${MEGA_ID}
    .uc-offer-icon {

      font-size:40px;

      line-height:1.1;

      white-space:nowrap;
    }


    #${MEGA_ID}
    .uc-gadget {

      background:#ffe69a;
    }


    #${MEGA_ID}
    .uc-beauty {

      background:#ffd1dc;
    }


    #${MEGA_ID}
    .uc-kitchen {

      background:#d9f2a7;
    }


    #${MEGA_ID}
    .uc-fashion {

      background:#e2c5ff;
    }



    /* =====================================================
       NEW ARRIVALS
       ===================================================== */

    .${NEW_GRID_CLASS} {

      width:100% !important;

      display:grid !important;

      grid-template-columns:
        repeat(4,minmax(0,1fr)) !important;

      gap:14px !important;

      overflow:visible !important;

      box-sizing:border-box !important;

      align-items:stretch !important;
    }


    .${PRODUCT_CLASS} {

      width:100% !important;

      min-width:0 !important;

      max-width:none !important;

      box-sizing:border-box !important;

      display:flex !important;

      flex-direction:column !important;

      flex:none !important;
    }


    /* SAME IMAGE SIZE */

    .${PRODUCT_CLASS} img {

      width:100% !important;

      aspect-ratio:1 / 1 !important;

      height:auto !important;

      object-fit:cover !important;

      display:block !important;
    }


    /* Remove old See More */

    .umecart-see-more,
    .uc-final-see-more,
    .uc-remove-see-more,
    .umecart-final-see-more {

      display:none !important;

      visibility:hidden !important;
    }



    /* =====================================================
       DESKTOP HEADER
       ===================================================== */

    @media (min-width:1024px) {

      header img,
      nav img {

        max-height:78px !important;

        width:auto !important;
      }


      /* Highlight search */

      header input[type="search"],
      header input[placeholder*="Search"],
      header input[placeholder*="search"],
      nav input[type="search"],
      nav input[placeholder*="Search"],
      nav input[placeholder*="search"] {

        display:block !important;

        width:330px !important;

        height:46px !important;

        padding:0 18px !important;

        border:2px solid #f2b900 !important;

        border-radius:25px !important;

        background:#fff !important;

        box-shadow:
          0 3px 12px rgba(0,0,0,.12) !important;

        outline:none !important;

        font-size:14px !important;

        box-sizing:border-box !important;
      }


      header input[type="search"]:focus,
      nav input[type="search"]:focus {

        border-color:#e5a900 !important;

        box-shadow:
          0 0 0 3px rgba(255,193,7,.20),
          0 4px 14px rgba(0,0,0,.12) !important;
      }
    }



    /* =====================================================
       TABLET
       ===================================================== */

    @media
    (min-width:768px)
    and
    (max-width:1023px) {

      .${NEW_GRID_CLASS} {

        grid-template-columns:
          repeat(3,minmax(0,1fr)) !important;

        gap:12px !important;
      }


      #${MEGA_ID}
      .uc-mega-grid {

        grid-template-columns:
          repeat(2,minmax(0,1fr));
      }
    }



    /* =====================================================
       MOBILE
       ===================================================== */

    @media (max-width:767px) {

      /* CATEGORY */

      #${CATEGORY_ID} {

        padding:12px 7px 16px;
      }


      #${CATEGORY_ID}
      .uc-category-title {

        font-size:17px;

        margin-bottom:10px;
      }


      #${CATEGORY_ID}
      .uc-category-grid {

        grid-template-columns:
          repeat(7,minmax(0,1fr));

        gap:5px;
      }


      #${CATEGORY_ID}
      .uc-category-card {

        min-height:82px;

        padding:5px 2px;

        font-size:8px;

        border-radius:8px;
      }


      #${CATEGORY_ID}
      .uc-category-icon {

        width:36px;

        height:36px;

        font-size:20px;

        margin-bottom:5px;
      }



      /* NEW ARRIVALS - 2 PER ROW */

      .${NEW_GRID_CLASS} {

        grid-template-columns:
          repeat(2,minmax(0,1fr)) !important;

        gap:10px !important;

        width:100% !important;

        overflow:visible !important;
      }


      .${PRODUCT_CLASS} {

        width:100% !important;

        min-width:0 !important;
      }


      .${PRODUCT_CLASS} img {

        width:100% !important;

        aspect-ratio:1 / 1 !important;

        height:auto !important;

        object-fit:cover !important;
      }



      /* MEGA - 2 PER ROW */

      #${MEGA_ID} {

        margin:22px auto;

        padding:0 7px;
      }


      #${MEGA_ID}
      .uc-mega-title {

        margin-bottom:12px;
      }


      #${MEGA_ID}
      .uc-mega-title h2 {

        font-size:17px;
      }


      #${MEGA_ID}
      .uc-mega-grid {

        grid-template-columns:
          repeat(2,minmax(0,1fr));

        gap:8px;
      }


      #${MEGA_ID}
      .uc-offer {

        min-height:120px;

        padding:10px;

        border-radius:9px;
      }


      #${MEGA_ID}
      .uc-offer h3 {

        font-size:12px;
      }


      #${MEGA_ID}
      .uc-offer p {

        font-size:10px;

        margin-bottom:8px;
      }


      #${MEGA_ID}
      .uc-offer span {

        padding:6px 8px;

        font-size:8px;
      }


      #${MEGA_ID}
      .uc-offer-icon {

        font-size:25px;
      }

    }

    `;


    document.head.appendChild(style);
  }



  /* =========================================================
     SHOP BY CATEGORY
     ========================================================= */

  function createCategory() {

    if (
      document.getElementById(CATEGORY_ID)
    ) return;


    const heroImg =
      findHeroImage();

    if (!heroImg) return;


    let hero =
      heroImg.closest('section');


    if (!hero) {

      hero =
        heroImg.closest('div');
    }


    if (
      !hero ||
      !hero.parentElement
    ) return;


    const section =
      document.createElement('section');

    section.id =
      CATEGORY_ID;


    section.innerHTML = `

      <div class="uc-category-title">

        SHOP BY
        <span>CATEGORY</span>

      </div>


      <div class="uc-category-grid">


        <a
          class="uc-category-card"
          href="/categories/gadgets-electronics"
        >

          <div class="uc-category-icon">
            📱
          </div>

          <div>
            Gadgets & Electronics
          </div>

        </a>


        <a
          class="uc-category-card"
          href="/categories/organic-mehndi-cones"
        >

          <div class="uc-category-icon">
            🌿
          </div>

          <div>
            Organic Mehndi Cones
          </div>

        </a>


        <a
          class="uc-category-card"
          href="/categories/health-wellness"
        >

          <div class="uc-category-icon">
            💪
          </div>

          <div>
            Health & Wellness
          </div>

        </a>


        <a
          class="uc-category-card"
          href="/categories/home-kitchen"
        >

          <div class="uc-category-icon">
            🏠
          </div>

          <div>
            Home & Kitchen
          </div>

        </a>


        <a
          class="uc-category-card"
          href="/categories/beauty-care"
        >

          <div class="uc-category-icon">
            💄
          </div>

          <div>
            Beauty & Care
          </div>

        </a>


        <a
          class="uc-category-card"
          href="/categories/e-books"
        >

          <div class="uc-category-icon">
            📚
          </div>

          <div>
            E-Books
          </div>

        </a>


        <a
          class="uc-category-card"
          href="/categories/fashion-lifestyle"
        >

          <div class="uc-category-icon">
            👗
          </div>

          <div>
            Fashion & Lifestyle
          </div>

        </a>


      </div>
    `;


    /*
      Put Category immediately
      after Hero.
    */

    hero.parentElement.insertBefore(
      section,
      hero.nextSibling
    );
  }



  /* =========================================================
     FIND NEW ARRIVALS SECTION
     ========================================================= */

  function findNewArrivalsSection() {

    const heading =
      findHeading('New Arrivals');

    if (!heading)
      return null;


    let current =
      heading.parentElement;


    /*
      Find the nearest container
      that actually contains products.
    */

    for (
      let i = 0;
      i < 12 && current;
      i++
    ) {

      const buttons =
        getAll(
          'button,a',
          current
        ).filter(el =>
          el.textContent
            .trim()
            .toLowerCase()
            .includes('add to cart')
        );


      if (
        buttons.length >= 6
      ) {

        return {
          heading:heading,
          section:current
        };
      }


      current =
        current.parentElement;
    }


    return null;
  }



  /* =========================================================
     SET NEW ARRIVALS GRID
     ========================================================= */

  function setupNewArrivals() {

    const data =
      findNewArrivalsSection();

    if (!data)
      return;


    const section =
      data.section;


    const buttons =
      getAll(
        'button,a',
        section
      ).filter(el =>
        el.textContent
          .trim()
          .toLowerCase()
          .includes('add to cart')
      );


    const cards = [];


    buttons.forEach(button => {

      let card =
        button.parentElement;


      for (
        let i = 0;
        i < 8 && card;
        i++
      ) {

        const img =
          card.querySelector('img');


        const rect =
          card.getBoundingClientRect();


        const text =
          card.textContent
            .toLowerCase();


        if (
          img &&
          text.includes('add to cart') &&
          rect.width >= 80 &&
          rect.height >= 100
        ) {

          cards.push(card);

          break;
        }


        card =
          card.parentElement;
      }

    });


    const uniqueCards =
      [...new Set(cards)];


    if (
      uniqueCards.length < 6
    ) return;


    const grid =
      uniqueCards[0].parentElement;


    if (!grid)
      return;


    grid.classList.add(
      NEW_GRID_CLASS
    );


    /*
      Remove old conflicting
      flex/grid styles.
    */

    grid.style.setProperty(
      'display',
      'grid',
      'important'
    );


    grid.style.setProperty(
      'width',
      '100%',
      'important'
    );


    grid.style.setProperty(
      'overflow',
      'visible',
      'important'
    );


    /*
      Responsive columns.
    */

    if (
      window.innerWidth >= 1024
    ) {

      grid.style.setProperty(
        'grid-template-columns',
        'repeat(4,minmax(0,1fr))',
        'important'
      );

      grid.style.setProperty(
        'gap',
        '14px',
        'important'
      );

    }

    else if (
      window.innerWidth >= 768
    ) {

      grid.style.setProperty(
        'grid-template-columns',
        'repeat(3,minmax(0,1fr))',
        'important'
      );

      grid.style.setProperty(
        'gap',
        '12px',
        'important'
      );

    }

    else {

      grid.style.setProperty(
        'grid-template-columns',
        'repeat(2,minmax(0,1fr))',
        'important'
      );

      grid.style.setProperty(
        'gap',
        '10px',
        'important'
      );
    }


    /*
      Make every product identical.
    */

    uniqueCards.forEach(card => {

      card.classList.add(
        PRODUCT_CLASS
      );


      card.style.setProperty(
        'width',
        '100%',
        'important'
      );


      card.style.setProperty(
        'min-width',
        '0',
        'important'
      );


      card.style.setProperty(
        'max-width',
        'none',
        'important'
      );


      card.style.setProperty(
        'flex',
        'none',
        'important'
      );


      const img =
        card.querySelector('img');


      if (img) {

        img.style.setProperty(
          'width',
          '100%',
          'important'
        );


        img.style.setProperty(
          'aspect-ratio',
          '1 / 1',
          'important'
        );


        img.style.setProperty(
          'height',
          'auto',
          'important'
        );


        img.style.setProperty(
          'object-fit',
          'cover',
          'important'
        );
      }

    });


    /*
      Remove See More completely.
    */

    getAll(
      'a,button,span,div',
      section
    ).forEach(el => {

      const text =
        el.textContent
          .trim()
          .replace(/\s+/g,' ')
          .toLowerCase();


      if (
        text === 'see more' ||
        text === 'see more →' ||
        text === '→ see more'
      ) {

        el.remove();
      }

    });

  }



  /* =========================================================
     CREATE MEGA DISCOUNT
     ========================================================= */

  function createMega() {

    /*
      Already created?
    */

    if (
      document.getElementById(MEGA_ID)
    ) return;


    const data =
      findNewArrivalsSection();


    if (!data)
      return;


    const newSection =
      data.section;


    const mega =
      document.createElement('section');


    mega.id =
      MEGA_ID;


    mega.innerHTML = `

      <div class="uc-mega-title">

        <span>🎁</span>

        <h2>
          MEGA DISCOUNT SHOP
        </h2>

      </div>


      <div class="uc-mega-grid">


        <!-- SMART GADGETS -->

        <a
          href="/categories/gadgets-electronics"
          class="uc-offer uc-gadget"
        >

          <div>

            <h3>
              Smart Gadgets
            </h3>

            <p>
              Up to 70% Off
            </p>

            <span>
              SHOP NOW →
            </span>

          </div>


          <div class="uc-offer-icon">
            ⌚🎧
          </div>

        </a>



        <!-- BEAUTY -->

        <a
          href="/categories/beauty-care"
          class="uc-offer uc-beauty"
        >

          <div>

            <h3>
              Beauty Essentials
            </h3>

            <p>
              Up to 65% Off
            </p>

            <span>
              SHOP NOW →
            </span>

          </div>


          <div class="uc-offer-icon">
            💄🧴
          </div>

        </a>



        <!-- KITCHEN -->

        <a
          href="/categories/home-kitchen"
          class="uc-offer uc-kitchen"
        >

          <div>

            <h3>
              Kitchen Must-Haves
            </h3>

            <p>
              Up to 60% Off
            </p>

            <span>
              SHOP NOW →
            </span>

          </div>


          <div class="uc-offer-icon">
            🍳🥣
          </div>

        </a>



        <!-- FASHION -->

        <a
          href="/categories/fashion-lifestyle"
          class="uc-offer uc-fashion"
        >

          <div>

            <h3>
              Fashion & Lifestyle
            </h3>

            <p>
              Up to 70% Off
            </p>

            <span>
              SHOP NOW →
            </span>

          </div>


          <div class="uc-offer-icon">
            👜👓
          </div>

        </a>


      </div>
    `;


    /*
      VERY IMPORTANT:

      Mega is inserted BEFORE
      the complete New Arrivals
      section.
    */

    newSection.parentElement.insertBefore(
      mega,
      newSection
    );

  }



  /* =========================================================
     REMOVE OLD CUSTOM MEGA / CATEGORY IF NECESSARY
     ========================================================= */

  function removeOldCustomSections() {

    /*
      These IDs belonged to older versions.
      Removing them prevents duplicates.
    */

    const oldIds = [

      'umecart-category-section',
      'umecart-mega-discount',
      'umecart-category-final',
      'umecart-mega-final',
      'umecart-category-final-v2',
      'umecart-mega-final-v2'

    ];


    oldIds.forEach(id => {

      const el =
        document.getElementById(id);

      if (el)
        el.remove();

    });


    /*
      Remove old custom styles.
    */

    const oldStyles = [

      'umecart-clean-final-style',
      'umecart-final-style-v2'

    ];


    oldStyles.forEach(id => {

      const el =
        document.getElementById(id);

      if (el)
        el.remove();

    });

  }



  /* =========================================================
     MAIN
     ========================================================= */

  function runAll() {

    /*
      Clean previous custom versions.
    */

    removeOldCustomSections();


    /*
      Add current CSS.
    */

    addStyles();


    /*
      Category after Hero.
    */

    createCategory();


    /*
      Mega BEFORE New Arrivals.
    */

    createMega();


    /*
      Arrange products.
    */

    setupNewArrivals();

  }



  /* =========================================================
     INITIAL LOAD
     ========================================================= */

  window.addEventListener(
    'load',
    runAll
  );


  setTimeout(
    runAll,
    700
  );


  setTimeout(
    runAll,
    1500
  );


  setTimeout(
    runAll,
    3000
  );


  setTimeout(
    runAll,
    5000
  );



  /* =========================================================
     WINDOW RESIZE
     ========================================================= */

  let resizeTimer;


  window.addEventListener(
    'resize',
    function () {

      clearTimeout(
        resizeTimer
      );


      resizeTimer =
        setTimeout(
          function () {

            setupNewArrivals();

          },
          250
        );

    }
  );



  /* =========================================================
     DYNAMIC WEBSITE CONTENT
     ========================================================= */

  let mutationTimer;


  const observer =
    new MutationObserver(
      function () {

        clearTimeout(
          mutationTimer
        );


        mutationTimer =
          setTimeout(
            runAll,
            600
          );

      }
    );


  observer.observe(
    document.body,
    {
      childList:true,
      subtree:true
    }
  );


})();
</script>