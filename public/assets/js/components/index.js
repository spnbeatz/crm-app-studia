
import init_charts from "./charts.js";
import customers_init from "./clients.js";
import { notifications_init } from "./notifications.js";
import orders_init from "./order.js";
import products_init from "./products.js";
import reports_init from "./reports.js";
import visits_init from "./visits.js";

// funkcja grupująca inicjowanie komponentów
export const initComponents = () => {
    reports_init();
    console.log("reports init")
    visits_init();
    console.log("visits init")
    init_charts();
    console.log("charts init")
    products_init();
    console.log('products init')
    customers_init();
    console.log("customers init")
    orders_init();
    console.log('orders init')
    notifications_init();
}