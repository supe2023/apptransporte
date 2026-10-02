import Vue from "vue";
import Router from "vue-router";
import Ls from './services/ls';
Vue.use(Router);

// Evita el error no controlado NavigationDuplicated cuando se hace push a la ruta actual
const originalPush = Router.prototype.push;
Router.prototype.push = function push(location) {
    return originalPush.call(this, location).catch(err => {
        if (err && err.name === 'NavigationDuplicated') return;
        throw err;
    });
};

const router = new Router({
    //hashbang: false,
    //history: true,
    //mode: 'hash',
    routes: [
        { path: "*", redirect: "/" },
        { path: "/", name: "login", component: require("./pages/auth/Login.vue").default },
        {
            path: "/app",
            name: 'app',
            component: require("./pages/app/App").default,
            meta: { requiresAuth: true },
            children: [{
                    path: "/app/home",
                    name: "app.home",
                    component: require("./pages/home/Home").default,
                    meta: { requiresAuth: true },
                },
                {
                    path: "/app/dashboard",
                    name: "app.dashboard",
                    component: require("./pages/dashboard/Dashboard").default,
                    meta: { requiresAuth: true },
                },
                {
                    path: "/app/dashboard-fraccionamiento",
                    name: "app.dashboard.fraccionamiento",
                    component: require("./pages/dashboard/DashboardFraccionamiento").default,
                    meta: { requiresAuth: true },
                },
                {
                    path: "/app/deposito/orden-liberacion",
                    name: "app.deposito.orden-liberacion",
                    component: require("./pages/deposito/OrdenLiberacion").default,
                    meta: { requiresAuth: true },
                },
                {
                    path: "/app/consulta-general",
                    name: "app.consulta-general",
                    component: require("./pages/consulta-general/ConsultaGeneral").default,
                    meta: { requiresAuth: true },
                },
                {
                    path: "/app/fraccionamiento",
                    name: "app.fraccionamiento",
                    component: require("./pages/fraccionamiento/List").default,
                    meta: { requiresAuth: true },
                },
                {
                    path: "/app/deposito-internamiento",
                    name: "app.deposito-internamiento",
                    component: require("./pages/deposito-internamiento/Depositos").default,
                    meta: { requiresAuth: true },
                    children: [{
                            path: "/",
                            name: "app.deposito-internamiento.list",
                            component: require("./pages/deposito-internamiento/components/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "create",
                            name: "app.deposito-internamiento.create",
                            component: require("./pages/deposito-internamiento/components/Create").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "edit/:id",
                            name: "app.deposito-internamiento.edit",
                            component: require("./pages/deposito-internamiento/components/Edit").default,
                            meta: { requiresAuth: true }
                        },
                    ]
                },
                {
                    path: "/app/apelacion",
                    name: "app.apelacion",
                    component: require("./pages/apelacion/Apelaciones").default,
                    meta: { requiresAuth: true },
                    children: [
                        {
                            path: "remito",
                            name: "app.apelacion.remito",
                            component: require("./pages/apelacion/remito/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "remito/add",
                            name: "app.apelacion.remito.add",
                            component: require("./pages/apelacion/remito/Add").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "remito/edit/:id",
                            name: "app.apelacion.remito.edit",
                            component: require("./pages/apelacion/remito/Edit").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recepcion",
                            name: "app.apelacion.recepcion",
                            component: require("./pages/apelacion/recepcion/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recepcion/edit/:id",
                            name: "app.apelacion.recepcion.edit",
                            component: require("./pages/apelacion/recepcion/Edit").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recepcion/atender/:id",
                            name: "app.apelacion.recepcion.atender",
                            component: require("./pages/apelacion/recepcion/Atender").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "reclamo",
                            name: "app.apelacion.reclamo.pendiente",
                            component: require("./pages/apelacion/reclamo/Pendiente").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "reclamo/atender/:id",
                            name: "app.apelacion.reclamo.atender",
                            component: require("./pages/apelacion/reclamo/Atender").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "correlativo",
                            name: "app.apelacion.correlativo",
                            component: require("./pages/apelacion/correlativo/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "distribucion",
                            name: "app.apelacion.distribucion",
                            component: require("./pages/apelacion/reporte/Distribucion").default,
                            meta: { requiresAuth: true }
                        },
                    ]
                },
                {
                    path: "/app/nulidad",
                    name: "app.nulidad",
                    component: require("./pages/nulidad/Nulidades").default,
                    meta: { requiresAuth: true },
                    children: [{
                            path: "recibidos",
                            name: "app.nulidad.recibidos",
                            component: require("./pages/nulidad/recibidos/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recibidos/registrar",
                            name: "app.nulidad.recibidos.registrar",
                            component: require("./pages/nulidad/recibidos/Registrar").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recibidos/atender/:id",
                            name: "app.nulidad.recibidos.atender",
                            component: require("./pages/nulidad/recibidos/Atender").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recibidos/edit/:id",
                            name: "app.nulidad.recibidos.edit",
                            component: require("./pages/nulidad/recibidos/Edit").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "enviados",
                            name: "app.nulidad.enviados",
                            component: require("./pages/nulidad/enviados/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "enviados/edit/:id",
                            name: "app.nulidad.enviados.edit",
                            component: require("./pages/nulidad/enviados/Edit").default,
                            meta: { requiresAuth: true }
                        },
                    ]
                },
                {
                    path: "/app/tramite",
                    name: "app.tramite",
                    component: require("./pages/tramite/Tramites").default,
                    meta: { requiresAuth: true },
                    children: [{
                            path: "remito",
                            name: "app.tramite.remito",
                            component: require("./pages/tramite/remito/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "remito/add",
                            name: "app.tramite.remito.add",
                            component: require("./pages/tramite/remito/Add").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "remito/edit/:id",
                            name: "app.tramite.remito.edit",
                            component: require("./pages/tramite/remito/Edit").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recepcion",
                            name: "app.tramite.recepcion",
                            component: require("./pages/tramite/recepcion/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recepcion/edit/:id",
                            name: "app.tramite.recepcion.edit",
                            component: require("./pages/tramite/recepcion/Edit").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "recepcion/atender/:id",
                            name: "app.tramite.recepcion.atender",
                            component: require("./pages/tramite/recepcion/Atender").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "bandeja",
                            name: "app.tramite.bandeja",
                            component: require("./pages/tramite/bandeja/Bandejas").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "mp",
                            name: "app.tramite.mp",
                            component: require("./pages/tramite/mp/List").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "mp/add",
                            name: "app.tramite.mp.add",
                            component: require("./pages/tramite/mp/Add").default,
                            meta: { requiresAuth: true }
                        },
                        {
                            path: "mp/edit/:id",
                            name: "app.tramite.mp.edit",
                            component: require("./pages/tramite/mp/Edit").default,
                            meta: { requiresAuth: true }
                        },
                    ]
                },
            ]
        }

    ]
});

router.beforeEach((to, from, next) => {
    if (to.meta.requiresAuth) {
        const access_token = Ls.get("access_token");
        if (access_token) {
            next();
        } else {
            next({ path: "/", query: { redirect: to.fullPath } });
        }
    }
    next();
});

export default router;
