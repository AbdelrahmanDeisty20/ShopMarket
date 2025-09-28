<script>
    // MegaShop frontend logic: translations EN/AR, products, filters, cart (localStorage), checkout export, auth
    const translations = {
        en: {
            siteTitle: "MegaShop",
            home: "Home",
            shop: "Shop",
            services: "Services",
            about: "About",
            faq: "FAQ",
            contact: "Contact",
            heroTitle: "Premium gear for modern life",
            heroText: "Curated products, fast shipping, and secure payments.",
            start: "Start Shopping",
            view: "View",
            addToCart: "Add to Cart",
            checkout: "Checkout",
            cart: "Cart"
        },
        ar: {
            // siteTitle: "ميجا شوب",
            home: "الرئيسية",
            shop: "المتجر",
            services: "الخدمات",
            about: "من نحن",
            faq: "الأسئلة",
            contact: "تواصل",
            heroTitle: "منتجات مميزة لحياة عصرية",
            heroText: "منتجات مختارة، شحن سريع، ودفع آمن.",
            start: "ابدأ التسوق",
            view: "عرض",
            addToCart: "أضف للعربة",
            checkout: "الدفع",
            cart: "العربة"
        }
    };
    const PRODUCTS = [{
        id: 1,
        title: "Classic Sneakers",
        cat: "Shoes",
        brand: "Nike",
        price: 59.99,
        img: 'web/assets/img/prod1.jpg'
    }, {
        id: 2,
        title: "Denim Jacket",
        cat: "Clothing",
        brand: "Levi's",
        price: 89.99,
        img: "assets/img/prod2.jpg"
    }, {
        id: 3,
        title: "Minimal Watch",
        cat: "Accessories",
        brand: "Fossil",
        price: 129.00,
        img: "assets/img/prod3.jpg"
    }, {
        id: 4,
        title: "Leather Bag",
        cat: "Bags",
        brand: "Fossil",
        price: 79.50,
        img: "assets/img/prod4.jpg"
    }, {
        id: 5,
        title: "Sport Shorts",
        cat: "Clothing",
        brand: "Adidas",
        price: 29.99,
        img: "assets/img/prod5.jpg"
    }, {
        id: 6,
        title: "Running Shoes",
        cat: "Shoes",
        brand: "Nike",
        price: 99.00,
        img: "assets/img/prod6.jpg"
    }, {
        id: 7,
        title: "Sunglasses",
        cat: "Accessories",
        brand: "RayBan",
        price: 49.50,
        img: "assets/img/prod7.jpg"
    }, {
        id: 8,
        title: "Backpack",
        cat: "Bags",
        brand: "North",
        price: 69.00,
        img: "assets/img/prod8.jpg"
    }];

    function $(s) {
        return document.querySelector(s)
    }

    function $all(s) {
        return Array.from(document.querySelectorAll(s))
    }

    function applyTranslations(lang) {
        document.documentElement.lang = lang;
        document.documentElement.dir = (lang === 'ar') ? 'rtl' : 'ltr';
        document.title = translations[lang].siteTitle || document.title;
        $all("[data-i18n]").forEach(el => {
            const k = el.getAttribute("data-i18n");
            if (translations[lang][k]) el.textContent = translations[lang][k];
        });
    }

    function initLang() {
        const saved = localStorage.getItem("site_lang") || (navigator.language.startsWith("ar") ? "ar" : "en");
        $all("#lang-switch").forEach(s => {
            s.value = saved;
            s.addEventListener("change", (e) => {
                localStorage.setItem("site_lang", e.target.value);
                applyTranslations(e.target.value);
                $all("#lang-switch").forEach(x => x.value = e.target.value);
            })
        });
        applyTranslations(saved);
    }

    function renderYear() {
        $("#year") && ($("#year").textContent = new Date().getFullYear())
    }

    function getCart() {
        return JSON.parse(localStorage.getItem("megashop_cart") || "[]")
    }

    function saveCart(c) {
        localStorage.setItem("megashop_cart", JSON.stringify(c))
    }

    // function updateCartCount() {
    //     const cnt = getCart().reduce((s, i) => s + i.qty, 0);
    //     $all("#cart-count").forEach(e => e.textContent = cnt)
    // }

    function addToCart(id) {
        const cart = getCart();
        const it = cart.find(x => x.id === id);
        if (it) it.qty++;
        else cart.push({
            id,
            qty: 1
        });
        saveCart(cart);
        updateCartCount();
        animateAdd();
    }

    function animateAdd() {
        const el = document.createElement("div");
        el.textContent = "Added";
        el.style.position = "fixed";
        el.style.right = "20px";
        el.style.top = "80px";
        el.style.padding = "8px 12px";
        el.style.background = "linear-gradient(90deg,#ff6b6b,#5eead4)";
        el.style.borderRadius = "8px";
        el.style.zIndex = 9999;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 900)
    }

    function renderProducts(list = PRODUCTS) {
        const wrap = $("#products-list");
        if (!wrap) return;
        wrap.innerHTML = "";
        list.forEach(p => {
            const card = document.createElement("div");
            card.className = "card fade-in";
            card.innerHTML =
                `<img src="${p.img}" alt="${p.title}" /><h3>${p.title}</h3><div style="color:var(--muted)">${p.brand} • ${p.cat}</div><div class="price">$${p.price.toFixed(2)}</div><div style="margin-top:10px"><button class="btn add" data-id="${p.id}" style="background:linear-gradient(90deg,#ff6b6b,#5eead4);border:0;padding:8px 10px;border-radius:8px;color:#071021">Add</button> <a class="btn" href="product.html?id=${p.id}" style="margin-left:8px">View</a></div>`;
            wrap.appendChild(card);
        });
        $all(".add").forEach(b => b.addEventListener("click", () => addToCart(parseInt(b.dataset.id))));
    }

    function applyFilters() {
        const cat = $("#filter-cat")?.value || "all";
        const brand = $("#filter-brand")?.value || "all";
        const q = $("#search-q")?.value?.toLowerCase() || "";
        let res = PRODUCTS.slice();
        if (cat !== "all") res = res.filter(r => r.cat === cat);
        if (brand !== "all") res = res.filter(r => r.brand === brand);
        if (q) res = res.filter(r => r.title.toLowerCase().includes(q) || r.brand.toLowerCase().includes(q));
        renderProducts(res);
    }

    function renderProductDetail() {
        const el = $("#product-detail");
        if (!el) return;
        const id = parseInt(new URLSearchParams(location.search).get("id") || "1");
        const p = PRODUCTS.find(x => x.id === id);
        if (!p) {
            el.innerHTML = "<p>Not found</p>";
            return;
        }
        el.innerHTML =
            `<div class="card" style="display:flex;gap:16px"><img src="${p.img}" style="width:420px;height:320px;object-fit:cover" /><div><h2>${p.title}</h2><p style="color:var(--muted)">${p.brand} • ${p.cat}</p><p style="margin-top:10px">Detailed description demo for product. High quality, warranty, and more.</p><div class="price" style="margin-top:12px">$${p.price.toFixed(2)}</div><div style="margin-top:12px"><button class="btn" id="add-prod" style="background:linear-gradient(90deg,#ff6b6b,#5eead4);border:0;padding:10px 12px;border-radius:8px">Add to Cart</button></div></div></div>`;
        $("#add-prod").addEventListener("click", () => addToCart(p.id));
    }

    function renderCartPage() {
        const el = $("#cart-table");
        if (!el) return;
        const cart = getCart();
        if (cart.length === 0) {
            el.innerHTML = "<p style='color:var(--muted)'>Cart is empty</p>";
            $("#order-summary") && ($("#order-summary").innerHTML = "");
            updateCartCount();
            return;
        }
        let html = "";
        let total = 0;

        $all(".qty").forEach(inp => inp.addEventListener("change", () => {
            const id = parseInt(inp.dataset.id);
            let v = parseInt(inp.value) || 1;
            const cart = getCart();
            const it = cart.find(x => x.id === id);
            if (it) {
                it.qty = v;
                saveCart(cart);
                renderCartPage();
                updateCartCount();
            }
        }));
        updateCartCount();
    }

    function renderCheckout() {
        const cart = getCart();
        const wrap = $("#checkout-summary");
        if (!wrap) return;
        if (cart.length === 0) {
            wrap.innerHTML = "<p style='color:var(--muted)'>Cart is empty</p>";
            return;
        }
        let total = 0;
        let rows = "";
        cart.forEach(i => {
            const p = PRODUCTS.find(x => x.id === i.id);
            const s = p.price * i.qty;
            total += s;
            rows += `<div class="order-row"><div>${p.title} x ${i.qty}</div><div>$${s.toFixed(2)}</div></div>`;
        });
        rows +=
            `<div class="order-row" style="font-weight:800"><div>Total</div><div>$${(total + 5).toFixed(2)}</div></div>`;
        wrap.innerHTML =
            `<div class="order-summary">${rows}<div style="margin-top:12px"><button id="place-order" class="btn" style="background:linear-gradient(90deg,#ff6b6b,#5eead4);padding:10px;border-radius:8px">Place Order</button> <button id="export-csv" class="btn" style="margin-left:8px;padding:10px;border-radius:8px">Export CSV</button></div></div>`;
        $("#place-order").addEventListener("click", placeOrder);
        $("#export-csv").addEventListener("click", () => {
            exportCartCSV();
        });
    }

    function placeOrder() {
        const name = $("#fname")?.value || "";
        const email = $("#femail")?.value || "";
        const phone = $("#fphone")?.value || "";
        const address = $("#faddress")?.value || "";
        const city = $("#fcity")?.value || "";
        const country = $("#fcountry")?.value || "";
        if (!name || !email || !address) {
            alert("Please complete name, email and address.");
            return;
        }
        const order = {
            id: "ORD" + Date.now(),
            customer: {
                name,
                email,
                phone,
                address,
                city,
                country
            },
            items: getCart(),
            created: new Date().toISOString()
        };
        const csv = orderToCSV(order);
        const blob = new Blob([csv], {
            type: "text/csv;charset=utf-8;"
        });
        const url = URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url;
        a.download = order.id + ".csv";
        document.body.appendChild(a);
        a.click();
        a.remove();
        localStorage.removeItem("megashop_cart");
        updateCartCount();
        renderCheckout();
        alert("Order placed (demo). CSV downloaded for import.");
    }

    function orderToCSV(order) {
        const rows = [
            ["order_id", "customer_name", "customer_email", "customer_phone", "address", "city", "country",
                "product_id", "product_title", "qty", "unit_price", "line_total"
            ]
        ];
        order.items.forEach(it => {
            const p = PRODUCTS.find(x => x.id === it.id);
            rows.push([order.id, order.customer.name, order.customer.email, order.customer.phone, order.customer
                .address, order.customer.city, order.customer.country, p.id, p.title, it.qty, p.price, (
                    p.price * it.qty).toFixed(2)
            ]);
        });
        return rows.map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(",")).join("\n");
    }

    function exportCartCSV() {
        const cart = getCart();
        if (cart.length === 0) {
            alert("Cart empty");
            return;
        }
        const order = {
            id: "CART_EXPORT_" + Date.now(),
            customer: {
                name: "",
                email: "",
                phone: "",
                address: "",
                city: "",
                country: ""
            },
            items: cart,
            created: new Date().toISOString()
        };
        const csv = orderToCSV(order);
        const blob = new Blob([csv], {
            type: "text/csv;charset=utf-8;"
        });
        const url = URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url;
        a.download = order.id + ".csv";
        document.body.appendChild(a);
        a.click();
        a.remove();
    }
    // --- Authentication (localStorage-based demo) ---
    // init bindings
    document.addEventListener("DOMContentLoaded", () => {
        initLang();
        renderYear();
        updateCartCount();
        renderProducts();
        renderCartPage();
        renderCheckout();
        renderProductDetail();
        $("#filter-cat")?.addEventListener("change", applyFilters);
        $("#filter-brand")?.addEventListener("change", applyFilters);
        $("#search-q")?.addEventListener("input", applyFilters);
    });
</script>
<script>
    $(document).ready(function() {
        alert('gfwrge')
    })
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>


@stack('js')
