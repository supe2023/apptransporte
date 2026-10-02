<template>
    <div>
        <v-card>

            <v-card-text>

                <v-row class="mt-1">
                    <v-col cols="3" class="pt-0">
                        <v-card>
                            <v-card-text>
                                # de solicitudes ordinario <strong>{{ solicitudes_ordinario }}</strong><br>
                                # de solicitudes coactivo <strong>{{ solicitudes_coactivo }}</strong><br>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="3" class="pt-0">
                        <v-card>
                            <v-card-text>
                                # de resoluciones ordinario <strong>{{ resoluciones_ordinario }}</strong><br>
                                # de resoluciones coactivo <strong>{{ resoluciones_coactivo }}</strong><br>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12" sm="5">
                        <v-btn class="ml-1" color="entidad" dark @click="index()">Buscar</v-btn>
                        <v-btn class="ml-1" color="entidad" dark @click="registrar()">Registrar solicitud</v-btn>
                    </v-col>
                </v-row>

                <v-row no-gutters>
                    <!-- <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Placa" v-model="filters.placa" @keyup.enter="index"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="Papeleta"
                            v-model="filters.papeleta" @keyup.enter="index"></v-text-field>
                    </v-col> -->
                    <v-col cols="12" sm="1">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="DNI"
                            v-model="filters.dni" @keyup.enter="index"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Solicitante"
                            v-model="filters.solicitante" @keyup.enter="index"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="1">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Placa"
                            v-model="filters.placa" @keyup.enter="index"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Papeleta"
                            v-model="filters.papeleta" @keyup.enter="index"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-menu v-model="menuFechaDesde" :close-on-content-click="false" :nudge-right="40" lazy
                            transition="scale-transition" offset-y full-width min-width="290px">
                            <template v-slot:activator="{ on }">
                                <v-text-field class="ml-1" v-model="filters.fecha_desde" label="Fecha desde" readonly
                                    v-on="on" outlined dense clearable hide-details></v-text-field>
                            </template>
                            <v-date-picker v-model="filters.fecha_desde" no-title scrollable :min="periodoMin"
                                :max="periodoMax" @input="menuFechaDesde = false"></v-date-picker>
                        </v-menu>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-menu v-model="menuFechaHasta" :close-on-content-click="false" :nudge-right="40" lazy
                            transition="scale-transition" offset-y full-width min-width="290px">
                            <template v-slot:activator="{ on }">
                                <v-text-field class="ml-1" v-model="filters.fecha_hasta" label="Fecha hasta" readonly
                                    v-on="on" outlined dense clearable hide-details></v-text-field>
                            </template>
                            <v-date-picker v-model="filters.fecha_hasta" no-title scrollable :min="filters.fecha_desde"
                                :max="periodoMax" @input="menuFechaHasta = false">
                            </v-date-picker>
                        </v-menu>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-select clearable hide-details class="ml-1" v-model="filters.estado_id" :items="estados"
                            label="Estados" outlined dense item-text="descripcion" item-value="id">
                        </v-select>
                    </v-col>

                    <!-- <v-col cols="12" sm="2" class="mt-1">
                        <v-select clearable hide-details class="ml-1" v-model="filters.ind_coactivo"
                            :items="tipo_fraccionamiento" label="Tipo" outlined dense item-text="descripcion"
                            item-value="id">
                        </v-select>
                    </v-col> -->

                    <v-col cols="12" sm="2" class="mt-1">
                        <v-select clearable hide-details class="ml-1" v-model="filters.por_notificar"
                            :items="por_notificar" label="Notificación" outlined dense item-text="descripcion"
                            item-value="id">
                        </v-select>
                    </v-col>
                </v-row>

            </v-card-text>

        </v-card>

        <v-data-table v-if="data.length>0" :headers="headers" :items="data" :options.sync="options"
            :server-items-length="total" dense hide-default-header :footer-props="rowsPerPageItems">
            <template v-slot:header="{ props: { headers } }">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Acciones</th>
                        <th>Fecha</th>
                        <th>Solicitante</th>
                        <th>Placa</th>
                        <th>Papeleta</th>
                        <th>Exp. coactivo</th>
                        <th>Estado</th>
                        <th>Estado / Situación</th>
                        <th>cancelado/total</th>
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index) in items" :key="item.id_deposito">
                        <td>{{ index+1 }}</td>
                        <td>
                            <v-btn v-if="item.id_reclamo==null && item.estado_id!=51" text color="green" class="ma-2 white--text" small
                                @click="validarFraccionamiento(item)">
                                Validar
                                <v-icon right dark>
                                    mdi-file-multiple
                                </v-icon>
                            </v-btn>
                            <v-btn v-if="item.id_reclamo!=null" text color="red" class="ma-2 white--text" small
                                @click="verFormatoResolucion(item)">
                                ver res.
                                <v-icon right dark>
                                    mdi-file-pdf-outline
                                </v-icon>
                            </v-btn>
                            <v-btn v-if="item.id_resolucion_perdida!=null" text color="red" class="ma-2 white--text"
                                small @click="verFormatoResolucionPerdida(item)">
                                ver res. per.
                                <v-icon right dark>
                                    mdi-file-pdf-outline
                                </v-icon>
                            </v-btn>
                            <v-btn v-if="item.id_reclamo!=null && item.estado_id==45" text color="success"
                                class="ma-2 white--text" small @click="notificar(item)">
                                notificar
                                <v-icon right dark>
                                    mdi-email-send-outline
                                </v-icon>
                            </v-btn>
                        </td>
                        <td>{{ item.fecha_formateado }}</td>
                        <td>{{ item.dni }}-{{ item.solicitante }}<br>
                            {{ item.celular }}-{{ item.correo }}
                        </td>
                        <td> {{ item.placa }}</td>
                        <td> {{ item.papeleta }}</td>
                        <td>{{ item.nro_expediente }}</td>
                        <td>{{ item.estado.descripcion }}</td>
                        <td>{{ (item.papeleta_estado)?item.papeleta_estado.estado+' / '+item.papeleta_estado.movimiento:'' }}
                        </td>
                        <td>
                            {{ (item.detalle_pago)?'cuotas '+item.detalle_pago.cuotas_pagadas+' / '+item.detalle_pago.cuotas_total:'' }}<br>
                            {{ (item.detalle_pago)?'monto '+item.detalle_pago.monto_pagadas+' / '+item.detalle_pago.monto_total:'' }}
                        </td>
                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados para su busqueda.
        </v-alert>

        <v-dialog v-model="showLoader" persistent width="300" style="z-index:9999999">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                </v-card-text>
            </v-card>
        </v-dialog>

        <v-dialog :value="dialogValidarFraccionar" persistent width="50%">
            <v-card>
                <v-card-title>
                    <span class="font-weight-black">
                        GENERAR RESOLUCIÓN
                    </span>
                </v-card-title>
                <v-divider></v-divider>
                <v-card-text class="pb-0">

                    <v-form v-model="validForm" ref="form" lazy-validation>
                        <v-row>
                            <v-col cols="12">
                                <h3><strong>Adjuntos</strong></h3>
                                <a v-for="item in item.fraccionamiento_file" :key="item.id"
                                    :href="`${files}/${item.id_fraccionamiento}/${item.nombre}`"
                                    target="_black">{{ item.nombre }}<br></a>
                            </v-col>
                        </v-row>
                        <v-row no-gutters>
                            <v-col cols="12">
                                <label for="">N° de expediente de trámite</label><label class="font-italic" for="">
                                    FORMATO 2021-01-0000051759</label><br>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="6">
                                <v-select outlined label="Acciones" hide-details :items="acciones" item-text="descripcion"
                                    item-value="id" v-model="sistema_reclamo.accion" dense :rules="rules"></v-select>
                            </v-col>
                        </v-row>
                        <v-row class="d-flex align-center" v-if="sistema_reclamo.accion!='NPSE'">
                            <v-col cols="2 d-flex">
                                <v-text-field hide-details v-model="expediente.periodo" v-mask="'####'" outlined dense
                                    :rules="rules"></v-text-field>
                            </v-col>
                            <span>-</span>
                            <!-- <v-col cols="2">
                                <v-text-field hide-details v-model="expediente.tipo" v-mask="'##'" outlined dense
                                    :rules="rules"></v-text-field>
                            </v-col> -->
                            <!-- <span>-</span> -->
                            <v-col cols="4">
                                <v-text-field hide-details v-model="expediente.numero" outlined dense :rules="rules">
                                </v-text-field>
                            </v-col>
                        </v-row>
                        <v-row>
                            <v-col cols="3" v-if="sistema_reclamo.accion!='NPSE'">
                                <v-text-field label="Fecha" hide-details v-model="sistema_reclamo.fec_doc_reclamo"
                                    v-mask="'##/##/####'" outlined dense :rules="rules"></v-text-field>
                            </v-col>
                            <v-col cols="3" v-if="sistema_reclamo.accion!='NPSE'">
                                <v-text-field label="Nro folios" hide-details v-model="sistema_reclamo.nro_folios"
                                    v-mask="'####'" outlined dense :rules="rules"></v-text-field>
                            </v-col>                            
                        </v-row>                        
                        <v-row no-gutters class="pb-2" v-if="sistema_reclamo.accion!='A' && sistema_reclamo.accion!=null">
                            <v-col cols="12">
                                <v-textarea :rules="rules" hide-details v-model="sistema_reclamo.observacion" label="Motivo de desaprobación"
                                    outlined dense>
                                </v-textarea>
                            </v-col>
                        </v-row>
                    </v-form>
                </v-card-text>
                <v-divider></v-divider>
                <v-card-actions class="d-flex justify-space-between">
                    <v-btn class="mt-1" color="entidad" dark @click="cerrarFraccionamiento()">Cerrar</v-btn>                    
                    <v-btn class="mt-1" color="green" dark @click="confirmar()" :disabled="disabled">
                        CONFIRMAR</v-btn>
                    <!-- <v-btn class="mt-1" color="red" dark @click="showMensaje=true">NO PROCEDE</v-btn> -->
                </v-card-actions>
            </v-card>
        </v-dialog>

        <v-dialog v-model="showErros" max-width="30%" persistent>
            <v-card>
                <v-card-title class="headline grey lighten-2" primary-title>
                    ¡Atenci&oacute;n!
                </v-card-title>

                <v-card-text>
                    <div v-if="errores">
                        <ul v-for="error in errores" v-bind:key="error">
                            <li> {{ error }}</li>
                        </ul>
                    </div>
                </v-card-text>

                <v-divider></v-divider>

                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="primary" text @click="showErros=false">Ok</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>        

    </div>
</template>

<script>
    export default {
        data() {
            return {
                validForm: false,
                validForm1: false,
                menuFechaDesde: false,
                menuFechaHasta: false,
                rules: [v => !!v || "*"],
                filters: {},
                data: [],
                total: 0,
                options: {},
                showLoader: false,
                headers: [],
                rowsPerPageItems: {
                    'items-per-page-options': [5, 10, 15]
                },
                item: {},
                dialogValidarFraccionar: false,
                periodoMax: moment(Date.now()).format("YYYY-MM-DD"),
                periodoMin: moment(Date.now()).format("YYYY") + "-01-01",
                solicitudes_ordinario: 0,
                resoluciones_ordinario: 0,
                solicitudes_coactivo: 0,
                resoluciones_coactivo: 0,
                estados: [{
                        id: 45,
                        descripcion: 'PARA EVALULAR'
                    },
                    {
                        id: 51,
                        descripcion: 'DESAPROBADO'
                    },
                    {
                        id: 47,
                        descripcion: 'CON RESOLUCIÓN'
                    },
                    {
                        id: 46,
                        descripcion: 'CON RESOLUCIÓN PERDIDA'
                    },
                ],
                tipo_fraccionamiento: [{
                        id: '2',
                        descripcion: 'ORDINARIO'
                    },
                    {
                        id: '1',
                        descripcion: 'COACTIVO'
                    },
                ],
                por_notificar: [{
                        id: '',
                        descripcion: 'TODOS'
                    },
                    {
                        id: '1',
                        descripcion: 'POR NOTIFICAR'
                    },
                ],
                sistema_reclamo: {
                    fec_doc_reclamo: null,
                    nro_folios: null,
                    accion: null,
                    observacion: null
                },
                expediente: {
                    periodo: null,
                    tipo: null,
                    numero: null
                },
                showErros: false,
                errores: [],
                files: baseURL + '/storage/app/public/fraccionamiento',
                disabled: false,
                showMensaje: false,
                rol: null,
                acciones:[                    
                    { id:'A',descripcion:'APROBAR'},                   
                    { id:'NPCE',descripcion:'NO PROCEDE CON EXP.'},                                   
                    { id:'NPSE',descripcion:'NO PROCEDE SIN EXP.'},
                ],
            }
        },
        watch: {
            options: {
                handler() {
                    this.index()
                },
                deep: true,
            },
        },
        computed: {},
        mounted() {
            this.index();
        },
        methods: {
            index() {

                this.showLoader = true

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    placa: this.filters.placa,
                    dni: this.filters.dni,
                    solicitante: this.filters.solicitante,
                    papeleta: this.filters.papeleta,
                    fecha_desde: this.filters.fecha_desde,
                    fecha_hasta: this.filters.fecha_hasta,
                    estado_id: this.filters.estado_id,
                    ind_coactivo: this.filters.ind_coactivo,
                    por_notificar: this.filters.por_notificar,
                }
                axios.get('api/deposito/fraccionamiento', {
                        params: params
                    })
                    .then(response => {
                        // console.log(response)
                        this.showLoader = false
                        this.data = response.data.data.data
                        this.total = response.data.data.total
                        this.solicitudes_ordinario = response.data.solicitudes_ordinario
                        this.resoluciones_ordinario = response.data.resoluciones_ordinario
                        this.solicitudes_coactivo = response.data.solicitudes_coactivo
                        this.resoluciones_coactivo = response.data.resoluciones_coactivo
                    })
                    .catch(error => {
                        this.showLoader = false
                    })
            },
            validarFraccionamiento(value) {
                this.item = value
                this.expediente.periodo = moment(Date.now()).format("YYYY")
                this.dialogValidarFraccionar = true
                this.sistema_reclamo.observacion = value.observacion
            },
            confirmar() {

                if (this.$refs.form.validate()) {
                    if (this.sistema_reclamo.accion == 'A') {
                        this.aprobar();
                    }
                    if (this.sistema_reclamo.accion == 'NPCE') {
                        this.desaprobarConExpediente();
                    }
                    if (this.sistema_reclamo.accion == 'NPSE') {
                        this.desaprobarSinExpediente();
                    }                    
                }                
            },
            aprobar(){

                this.showLoader = true
                        
                this.disabled = true
                
                let data = {
                    id: this.item.id,
                    periodo: this.expediente.periodo,
                    // tipo: this.expediente.tipo,
                    numero: this.expediente.numero,
                    fec_doc_reclamo: this.sistema_reclamo.fec_doc_reclamo,
                    nro_folios: this.sistema_reclamo.nro_folios,
                    accion: this.sistema_reclamo.accion,
                    observacion: this.sistema_reclamo.observacion,
                }
                axios.post('api/deposito/fraccionamiento/aprobar', data)
                    .then(response => {
                        this.showLoader = false
                        this.index();
                        this.cerrarFraccionamiento();
                        alert('operación relizada con éxito');
                    })
                    .catch(e => {
                        this.showLoader = false
                        if (e.response.status == 422) {

                            let errors = Object.values(e.response.data.error);
                            this.errores = errors.flat();
                            this.showErros = true
                            this.disabled = false
                        }
                    })
            },
            desaprobarConExpediente() {

                this.showLoader = true
                        
                this.disabled = true
                
                let data = {
                    id: this.item.id,
                    periodo: this.expediente.periodo,
                    // tipo: this.expediente.tipo,
                    numero: this.expediente.numero,
                    fec_doc_reclamo: this.sistema_reclamo.fec_doc_reclamo,
                    nro_folios: this.sistema_reclamo.nro_folios,
                    accion: this.sistema_reclamo.accion,
                    observacion: this.sistema_reclamo.observacion,
                }
                axios.post('api/deposito/fraccionamiento/desaprobar/con-expediente', data)
                    .then(response => {
                        this.showLoader = false
                        this.index();
                        this.cerrarFraccionamiento();
                        alert('operación relizada con éxito');
                    })
                    .catch(e => {
                        this.showLoader = false
                        if (e.response.status == 422) {

                            let errors = Object.values(e.response.data.error);
                            this.errores = errors.flat();
                            this.showErros = true
                            this.disabled = false
                        }
                    })
            },
            desaprobarSinExpediente() {

                this.showLoader = true
                        
                this.disabled = true
                
                let data = {
                    id: this.item.id,                    
                    observacion: this.sistema_reclamo.observacion,
                }
                axios.post('api/deposito/fraccionamiento/desaprobar/sin-expediente', data)
                    .then(response => {
                        this.showLoader = false
                        this.index();
                        this.cerrarFraccionamiento();
                        alert('operación relizada con éxito');
                    })
                    .catch(e => {
                        this.showLoader = false
                        if (e.response.status == 422) {

                            let errors = Object.values(e.response.data.error);
                            this.errores = errors.flat();
                            this.showErros = true
                            this.disabled = false
                        }
                    })
            },
            notificar(item) {

                this.showLoader = true

                let data = {
                    id: item.id
                }
                axios.post('api/deposito/fraccionamiento/notificar', data)
                    .then(response => {
                        this.showLoader = false
                        this.index();
                        alert('resolución aprobada y notificada con éxito');
                    })
                    .catch(e => {
                        this.showLoader = false
                        if (e.response.status == 422) {

                            let errors = Object.values(e.response.data.error);
                            this.errores = errors.flat();
                            this.showErros = true
                        }
                    })
            },
            verFormatoResolucion(item) {
                window.open(`${baseURL}` + '/reporte/fraccionamiento/fraccionamiento-resolucion/' + item.id);
            },
            verFormatoResolucionPerdida(item) {
                window.open(`${baseURL}` + '/reporte/fraccionamiento/fraccionamiento-resolucion-perdida/' + item.id);
            },
            cerrarFraccionamiento() {
                this.sistema_reclamo.fec_doc_reclamo = null
                this.sistema_reclamo.nro_folios = null
                this.sistema_reclamo.observacion = null
                this.expediente.periodo = null
                // this.expediente.tipo = null
                this.expediente.numero = null
                this.item = {}
                this.dialogValidarFraccionar = false
                this.showMensaje = false
                this.disabled = false
                this.sistema_reclamo.accion = null
            },
            registrar() {
                window.open(`${baseURL}` + '/fraccionar-mi-papeleta-manual');
            }

        }
    };
</script>

<style scoped>
</style>
