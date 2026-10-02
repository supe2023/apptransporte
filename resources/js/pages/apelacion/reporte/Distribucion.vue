<template>
    <div>

        <v-card>
            <v-card-title>Reporte de Gerencia para Distribución</v-card-title>
        </v-card>
        <v-card>

            <v-card-text>

                <v-row>
                    <v-col cols="12" sm="2">

                        <v-text-field v-model="filters.fec_inicial" label="Fecha Inicio" type="text"
                            required outlined dense v-mask="'##-##-####'" hint="dia-mes-año"
                            persistent-hint>
                        </v-text-field>

                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field v-model="filters.fec_final" label="Fecha Final" type="text"
                            required outlined dense v-mask="'##-##-####'" hint="dia-mes-año"
                            persistent-hint>
                        </v-text-field>
                    </v-col>

                    <v-col cols="12" sm="5">
                        <v-btn class="ml-1" color="entidad" dark @click="consultar">Buscar</v-btn>
                        <v-btn variant="outlined" class="ml-1" color="success" dark @click="exportToXlsx()">Exportar</v-btn>
                        <v-btn class="ml-1" color="cyan" dark @click="notificar()">Notificar</v-btn>
                    </v-col>

                    <v-col cols="12" sm="3" class="d-flex justify-end align-center ml-auto">
                        <v-btn color="black" dark @click="abrirCargos()">Cargos de Notificación</v-btn>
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
                        <th>Tipo doc.</th>
                        <th>N° documento</th>
                        <th>Exp. adm</th>
                        <th>Papeleta</th>
                        <th>Fecha</th>
                        <th>Administrado</th>
                        <th>Distrito</th>
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index ) in items" :key="item.numero_emision" >
                        <td>{{ from+index }}</td>
                        <td>{{ item.tipo_documento.descripcion}}</td>
                        <td>{{ item.numero_doc }}-{{ item.periodo }}-{{ item.sigla_doc }}</td>
                        <td>{{ (item.reclamo_procesado)?item.reclamo_procesado.nro_reclamo:'' }}</td>
                        <td>{{ (item.reclamo_procesado)?item.reclamo_procesado.papeleta:'' }}</td>
                        <td>{{ item.fecha }}</td>
                        <td>{{ item.reclamo_procesado.sistema_reclamo.sistema_reclamo_administrado.APE_NOM }}</td>
                        <td>{{ item.reclamo_procesado.sistema_reclamo.sistema_reclamo_administrado.ubi.NOM_DISTRITO}}</td>
                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados para su busqueda.
        </v-alert>

        <!-- Modal Cargos de Notificación -->
        <v-dialog v-model="dialogCargos" max-width="800" persistent>
            <v-card>
                <v-card-title class="headline deep-purple white--text">
                    Cargos de Notificación — Órdenes {{ anioFiltro }}
                    <v-spacer></v-spacer>
                    <v-btn icon dark @click="dialogCargos = false"><v-icon>mdi-close</v-icon></v-btn>
                </v-card-title>
                <v-card-text class="pt-4">
                    <v-row dense class="mb-2">
                        <v-col cols="12" sm="6">
                            <v-text-field
                                v-model="buscarNroOrden"
                                label="Buscar por N° Orden"
                                outlined dense clearable hide-details
                                prepend-inner-icon="mdi-magnify"
                                @keyup.enter="buscarOrdenes"
                                @click:clear="limpiarBusquedaOrdenes"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="2" class="d-flex align-center">
                            <v-btn color="deep-purple" dark small @click="buscarOrdenes">Buscar</v-btn>
                        </v-col>
                    </v-row>
                    <v-data-table
                        :headers="headersCargos"
                        :items="ordenes2026"
                        :loading="loadingOrdenes"
                        :server-items-length="cargosTotal"
                        :options.sync="cargosOptions"
                        :footer-props="{ 'items-per-page-options': [10, 20, 50] }"
                        loading-text="Cargando órdenes..."
                        dense
                        no-data-text="No hay órdenes para el año seleccionado."
                    >
                        <template v-slot:item.nro="{ index }">
                            {{ ((cargosOptions.page - 1) * cargosOptions.itemsPerPage) + index + 1 }}
                        </template>
                        <template v-slot:item.TIPO_ENVIO="{ item }">
                            {{ item.TIPO_ENVIO }}
                        </template>
                        <template v-slot:item.acciones="{ item }">
                            <div class="d-flex flex-row align-center" style="gap: 6px;">
                                <v-btn small color="orange darken-2" dark @click="generarCargosOrden(item)">
                                    <v-icon small class="mr-1">mdi-file-pdf-box</v-icon>
                                    Generar PDF
                                </v-btn>
                                <v-btn small color="teal darken-2" dark @click="verCargosEscaneados(item)">
                                    <v-icon small class="mr-1">mdi-image-multiple</v-icon>
                                    Cargos
                                </v-btn>
                            </div>
                        </template>
                    </v-data-table>
                </v-card-text>
            </v-card>
        </v-dialog>

        <!-- Modal Cargos Escaneados -->
        <v-dialog v-model="dialogCargosEscaneados" max-width="900" persistent>
            <v-card>
                <v-card-title class="headline teal darken-2 white--text">
                    Cargos Escaneados — Orden {{ ordenSeleccionada ? ordenSeleccionada.NRO_ORDEN : '' }}
                    <v-spacer></v-spacer>
                    <v-btn icon dark @click="dialogCargosEscaneados = false"><v-icon>mdi-close</v-icon></v-btn>
                </v-card-title>
                <v-card-text class="pt-4">
                    <v-row dense class="mb-2" align="center">
                        <v-col cols="12" sm="6">
                            <v-text-field
                                v-model="buscarCargo"
                                label="Buscar cargo"
                                outlined dense clearable hide-details
                                prepend-inner-icon="mdi-magnify"
                                placeholder="Correlativo, archivo o fecha"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6" class="d-flex justify-end align-center">
                            <v-btn
                                small
                                color="teal darken-2"
                                dark
                                :loading="descargandoCargosPdf"
                                :disabled="cargosEscaneadosFiltrados.length === 0"
                                @click="descargarCargosEscaneadosPdf"
                            >
                                <v-icon small class="mr-1">mdi-download-multiple</v-icon>
                                Descargar todos ({{ cargosEscaneadosFiltrados.length }})
                            </v-btn>
                        </v-col>
                    </v-row>
                    <v-data-table
                        :headers="headersCargosEscaneados"
                        :items="cargosEscaneadosFiltrados"
                        :loading="loadingCargosEscaneados"
                        loading-text="Cargando cargos escaneados..."
                        dense
                        no-data-text="No se encontraron cargos escaneados para esta orden."
                    >
                        <template v-slot:item.nro="{ index }">
                            {{ index + 1 }}
                        </template>
                        <template v-slot:item.NRO_CORRELATO="{ item }">
                            {{ item.NRO_ORDEN }}-{{ item.NRO_CORRELATO }}
                        </template>
                        <template v-slot:item.FEC_ENTREGA="{ item }">
                            {{ item.FEC_ENTREGA || 'S/F' }}
                        </template>
                        <template v-slot:item.acciones="{ item }">
                            <v-btn small color="teal darken-2" dark @click="abrirEscaneado(item)">
                                <v-icon small class="mr-1">mdi-eye</v-icon>
                                Ver
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-card-text>
            </v-card>
        </v-dialog>

        <!-- Modal Registrar Orden -->
        <v-dialog v-model="dialogNotificar" max-width="500" persistent>
            <v-card>
                <v-card-title class="headline cyan white--text">
                    Registrar Orden
                </v-card-title>
                <v-card-text class="pt-4">
                    <v-row>
                        <v-col cols="12">
                            <v-select
                                v-model="ordenForm.tipo_orden"
                                :items="tiposOrden"
                                item-text="text"
                                item-value="value"
                                label="Tipo de orden"
                                outlined
                                dense
                                required
                            ></v-select>
                        </v-col>
                        <v-col cols="12">
                            <v-file-input
                                v-model="ordenForm.archivo"
                                label="Subir Excel"
                                accept=".xlsx,.xls"
                                outlined
                                dense
                                prepend-icon="mdi-microsoft-excel"
                                @change="validarExcel"
                            ></v-file-input>
                        </v-col>
                        <v-col cols="12" v-if="excelError">
                            <v-alert dense type="error" class="mb-0">{{ excelError }}</v-alert>
                        </v-col>
                        <v-col cols="12" v-if="excelItemCount !== null && !excelError">
                            <v-alert dense type="success" class="mb-0">
                                Archivo válido — <strong>{{ excelItemCount }}</strong> registro(s) encontrado(s).
                            </v-alert>
                        </v-col>
                        <v-col cols="12" v-if="ordenResultado">
                            <v-alert dense type="info" class="mb-0">
                                <div class="font-weight-bold mb-1">Orden creada exitosamente</div>
                                <div><strong>N° Orden:</strong> {{ ordenResultado.NRO_ORDEN }}</div>
                                <div><strong>Tipo:</strong> {{ ordenResultado.TIPO_ENVIO }}</div>
                                <div><strong>Cantidad:</strong> {{ ordenResultado.CANT_DOCUMENTOS }} documento(s)</div>
                            </v-alert>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn text @click="dialogNotificar = false">Cancelar</v-btn>
                    <v-btn v-if="!ordenResultado" color="cyan" dark @click="crearOrdenNotificacion()">Crear orden de Notificacion</v-btn>
                    <v-btn v-if="ordenResultado" color="orange darken-2" dark @click="generarCargos()">Generar Cargos de Notificación</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

    </div>
</template>

<script>

    import * as XLSX from '../../../../../node_modules/xlsx/xlsx';

    export default {

        data() {
            return {
                filters: {
                    fec_inicial:'',
                    fec_final:''
                },
                data: [],
                total: 0,
                from: 0,
                options: {'items-per-page': 20 },
                headers: [],
                rowsPerPageItems:{'items-per-page-options': [20,15] },
                dataEstados: [],
                dialog: false,
                numero_emision: null,
                dialog_file: false,
                dialogNotificar: false,
                ordenForm: {
                    tipo_orden: null,
                    archivo: null
                },
                tiposOrden: [
                    { text: 'Individual', value: 'individual' },
                    { text: 'Masivo', value: 'masivo' }
                ],
                excelError: null,
                excelItemCount: null,
                excelData: [],
                ordenResultado: null,

                // Modal Cargos
                dialogCargos: false,
                ordenes2026: [],
                loadingOrdenes: false,
                anioFiltro: 2026,
                buscarNroOrden: '',
                cargosTotal: 0,
                cargosOptions: { page: 1, itemsPerPage: 10 },
                headersCargos: [
                    { text: '#',             value: 'nro',               sortable: false, width: '50px' },
                    { text: 'N° Orden',      value: 'NRO_ORDEN',         sortable: false },
                    { text: 'Tipo',          value: 'TIPO_ENVIO',        sortable: false },
                    { text: 'Documentos',    value: 'CANT_DOCUMENTOS',   sortable: false },
                    { text: 'Fecha',         value: 'FEC_ORDEN',         sortable: false },
                    { text: 'Acciones',      value: 'acciones',          sortable: false, align: 'center' }
                ],

                // Modal Cargos Escaneados
                dialogCargosEscaneados: false,
                ordenSeleccionada: null,
                cargosEscaneados: [],
                buscarCargo: '',
                loadingCargosEscaneados: false,
                descargandoCargosPdf: false,
                headersCargosEscaneados: [
                    { text: '#',                 value: 'nro',             sortable: false, width: '50px' },
                    { text: 'Correlativo',       value: 'NRO_CORRELATO',   sortable: false },
                    { text: 'Fecha entrega',     value: 'FEC_ENTREGA',     sortable: false },
                    { text: 'Archivo',           value: 'NOMBRE_ARCHIVO',  sortable: false },
                    { text: 'Acciones',          value: 'acciones',        sortable: false, align: 'center' }
                ]
            }
        },
        watch: {
            options: {
                handler() {
                    this.consultar()
                },
                deep: true,
            },
            cargosOptions: {
                handler() {
                    if (this.dialogCargos) this.cargarOrdenes();
                },
                deep: true,
            },
            //'filters.fec_inicial': 'validateDates',
            //'filters.fec_final': 'validateDates'
        },
        computed: {
            cargosEscaneadosFiltrados() {
                if (!this.buscarCargo || this.buscarCargo.trim() === '') {
                    return this.cargosEscaneados;
                }
                const texto = this.buscarCargo.toLowerCase().trim();
                return this.cargosEscaneados.filter(c => {
                    const correlativo = (c.NRO_ORDEN + '-' + c.NRO_CORRELATO).toLowerCase();
                    const nombre      = (c.NOMBRE_ARCHIVO || '').toLowerCase();
                    const fecha       = (c.FEC_ENTREGA || '').toLowerCase();
                    return correlativo.includes(texto) || nombre.includes(texto) || fecha.includes(texto);
                });
            }
        },
        mounted() {
            this.consultar();
            this.setCurrentDate();
        },

        methods: {
            consultar() {

                this.$store.commit('util/showLoader',null,{ root:true })

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    fec_inicial: this.filters.fec_inicial,
                    fec_final: this.filters.fec_final

                }

                axios.get('api/deposito/apelacion/distribucion',{params:params})
                    .then(response => {
                        this.$store.commit('util/hideLoader',null,{ root:true })
                        this.data = response.data.data
                        this.total = response.data.total
                        this.from = response.data.from
                    })
                    .catch(error => {
                        this.$store.commit('util/hideLoader',null,{ root:true })
                    })
            },
            exportToXlsx() {

                this.$store.commit('util/showLoader',null,{ root:true })

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    fec_inicial: this.filters.fec_inicial,
                    fec_final: this.filters.fec_final

                }

                axios.get('api/deposito/apelacion/getDatosExcel',{params:params})
                    .then(response => {
                        this.$store.commit('util/hideLoader',null,{ root:true })
                        let arrayData = response.data;
                        let arr = [];
                        let num = 1;
                        for (const iterator of arrayData) {

                            let arreglo = {
                                "orden": iterator.ITEM,
                                "expediente": iterator.nro_reclamo,
                                "tipo": "RESOLUCION DE APELACION",
                                "papeleta": iterator.papeleta,
                                "placa": iterator.placa,
                                "dirigido": "SOLICITANTE",
                                "nombre":iterator.APE_NOM,
                                "direccion": iterator.DIRECCION,
                                "distrito": iterator.DISTRITO,
                                "numero": iterator.NUMERO_RESOLUCION
                            }
                            num++;
                            arr.push(arreglo);
                        }
                        // Crear una hoja de cálculo
                        const ws = XLSX.utils.json_to_sheet(arr);

                        // Crear un libro de trabajo
                        const wb = XLSX.utils.book_new();
                        XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');

                        // Generar archivo XLSX
                        const wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });

                        // Crear un enlace para la descarga
                        const blob = new Blob([wbout], { type: 'application/octet-stream' });
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'ReporteResolucionesGFT.xlsx';
                        a.click();
                        window.URL.revokeObjectURL(url);
                    })
                    .catch(error => {
                        this.$store.commit('util/hideLoader',null,{ root:true })
                    })

            },

            setCurrentDate() {
                const now = new Date();
                const day = String(now.getDate()).padStart(2, '0');
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const year = now.getFullYear();
                const currentDate = `${day}-${month}-${year}`;

                const oneWeekAgo = new Date(now);
                oneWeekAgo.setDate(now.getDate() - 7);

                const dayOneWeekAgo = String(oneWeekAgo.getDate()).padStart(2, '0');
                const monthOneWeekAgo = String(oneWeekAgo.getMonth() + 1).padStart(2, '0');
                const yearOneWeekAgo = oneWeekAgo.getFullYear();

                const pastDate = `${dayOneWeekAgo}-${monthOneWeekAgo}-${yearOneWeekAgo}`;

                this.filters.fec_inicial = pastDate;
                this.filters.fec_final = currentDate;
                //this.filters.fec_inicial = '01-01-2024';
                //this.filters.fec_final = '03-01-2024';
            },

            // validateDates() {
            //     const now = new Date();
            //     const formatDate = (dateStr) => {
            //         const [day, month, year] = dateStr.split('-');
            //         return new Date(`${year}-${month}-${day}`);
            //     };
            //     const fecInicialDate = formatDate(this.filters.fec_inicial);
            //     const fecFinalDate = formatDate(this.filters.fec_final);
            //     if (fecInicialDate > now) {
            //         this.$store.commit('util/showSnackbar', { text: 'La fecha inicial no puede ser mayor a la fecha actual.', color: 'warning' }, { root: true });
            //         this.filters.fec_inicial = this.currentDate;
            //     }
            //     if (fecFinalDate > now) {
            //         this.$store.commit('util/showSnackbar', { text: 'La fecha final no puede ser mayor a la fecha actual.', color: 'warning' }, { root: true });
            //         this.filters.fec_final = this.currentDate;
            //     }
            // },

            notificar() {
                this.ordenForm = { tipo_orden: null, archivo: null };
                this.excelError = null;
                this.excelItemCount = null;
                this.excelData = [];
                this.ordenResultado = null;
                this.dialogNotificar = true;
            },

            validarExcel(file) {
                this.excelError = null;
                this.excelItemCount = null;
                this.excelData = [];

                if (!file) return;

                const HEADERS_REQUERIDOS = ['orden','expediente','tipo','papeleta','placa','dirigido','nombre','direccion','distrito','numero'];

                const reader = new FileReader();
                reader.onload = (e) => {
                    try {
                        const workbook = XLSX.read(e.target.result, { type: 'array' });
                        const sheet = workbook.Sheets[workbook.SheetNames[0]];
                        const rows = XLSX.utils.sheet_to_json(sheet, { header: 1 });

                        if (!rows || rows.length === 0) {
                            this.excelError = 'El archivo está vacío.';
                            return;
                        }

                        const headersArchivo = (rows[0] || []).map(h => String(h).trim().toLowerCase());
                        const faltantes = HEADERS_REQUERIDOS.filter(h => !headersArchivo.includes(h));

                        if (faltantes.length > 0) {
                            this.excelError = `El archivo no tiene los encabezados correctos. Faltan: ${faltantes.join(', ')}`;
                            return;
                        }

                        this.excelItemCount = rows.length - 1;
                        this.excelData = XLSX.utils.sheet_to_json(sheet);
                    } catch (err) {
                        this.excelError = 'No se pudo leer el archivo. Verifique que sea un Excel válido.';
                    }
                };
                reader.readAsArrayBuffer(file);
            },

            crearOrdenNotificacion() {
                if (this.excelError || this.excelItemCount === null) {
                    this.$store.commit('util/showSnackbar', { text: 'Debe subir un Excel válido antes de continuar.', color: 'warning' }, { root: true });
                    return;
                }
                if (!this.ordenForm.tipo_orden) {
                    this.$store.commit('util/showSnackbar', { text: 'Debe seleccionar el tipo de orden.', color: 'warning' }, { root: true });
                    return;
                }

                const xml = this.buildXml(this.excelData);

                this.$store.commit('util/showLoader', null, { root: true });
                axios.post('api/deposito/apelacion/crearOrdenNotificacion', {
                    tipo_orden: this.ordenForm.tipo_orden,
                    xml_data: xml
                })
                .then(response => {
                    this.$store.commit('util/hideLoader', null, { root: true });
                    this.ordenResultado = (response.data && response.data[0])
                        ? { ...response.data[0], TIPO_ORDEN: this.ordenForm.tipo_orden }
                        : null;
                    this.$store.commit('util/showSnackbar', { text: 'Orden de notificación creada correctamente.', color: 'success' }, { root: true });
                })
                .catch(error => {
                    this.$store.commit('util/hideLoader', null, { root: true });
                    this.$store.commit('util/showSnackbar', { text: 'Ocurrió un error al crear la orden.', color: 'error' }, { root: true });
                });
            },

            generarCargos() {
                const baseURL = document.getElementById('baseURL')?.value || window.location.origin;
                const url = baseURL + '/reporte/apelacion/cargo-notificacion/' + this.ordenResultado.NRO_ORDEN + '?tipo_orden=' + this.ordenResultado.TIPO_ORDEN;
                this.$store.commit('util/showLoader', null, { root: true });
                axios.get(url, { responseType: 'blob' })
                    .then(response => {
                        this.$store.commit('util/hideLoader', null, { root: true });
                        const blobUrl = URL.createObjectURL(new Blob([response.data], { type: 'application/pdf' }));
                        window.open(blobUrl, '_blank');
                    })
                    .catch(() => {
                        this.$store.commit('util/hideLoader', null, { root: true });
                        this.$store.commit('util/showSnackbar', { text: 'No se encontraron datos para generar el PDF de la orden: ' + this.ordenResultado.NRO_ORDEN, color: 'error' }, { root: true });
                    });
            },

            abrirCargos() {
                this.buscarNroOrden = '';
                this.cargosOptions = { page: 1, itemsPerPage: 10 };
                this.dialogCargos = true;
                this.cargarOrdenes();
            },

            cargarOrdenes() {
                this.loadingOrdenes = true;
                this.ordenes2026 = [];
                axios.get('api/deposito/apelacion/getOrdenesNotificacion', {
                    params: {
                        anio:      this.anioFiltro,
                        nro_orden: this.buscarNroOrden,
                        page:      this.cargosOptions.page || 1,
                        per_page:  this.cargosOptions.itemsPerPage || 10
                    }
                })
                    .then(response => {
                        this.ordenes2026 = response.data.data;
                        this.cargosTotal = Number(response.data.total);
                    })
                    .catch(() => {
                        this.$store.commit('util/showSnackbar', { text: 'Error al cargar las órdenes.', color: 'error' }, { root: true });
                    })
                    .finally(() => {
                        this.loadingOrdenes = false;
                    });
            },

            buscarOrdenes() {
                this.cargosOptions = { ...this.cargosOptions, page: 1 };
                this.cargarOrdenes();
            },

            limpiarBusquedaOrdenes() {
                this.buscarNroOrden = '';
                this.cargosOptions = { ...this.cargosOptions, page: 1 };
                this.cargarOrdenes();
            },

            generarCargosOrden(orden) {
                const tipo = orden.TIPO_ENVIO === 'Individual' ? 'individual' : 'masivo';
                const baseURL = document.getElementById('baseURL')?.value || window.location.origin;
                const url = baseURL + '/reporte/apelacion/cargo-notificacion/' + orden.NRO_ORDEN + '?tipo_orden=' + tipo;
                this.$store.commit('util/showLoader', null, { root: true });
                axios.get(url, { responseType: 'blob' })
                    .then(response => {
                        this.$store.commit('util/hideLoader', null, { root: true });
                        const blobUrl = URL.createObjectURL(new Blob([response.data], { type: 'application/pdf' }));
                        window.open(blobUrl, '_blank');
                    })
                    .catch(() => {
                        this.$store.commit('util/hideLoader', null, { root: true });
                        this.$store.commit('util/showSnackbar', { text: 'No se encontraron datos para generar el PDF de la orden: ' + orden.NRO_ORDEN, color: 'error' }, { root: true });
                    });
            },

            verCargosEscaneados(orden) {
                this.ordenSeleccionada = orden;
                this.cargosEscaneados = [];
                this.buscarCargo = '';
                this.dialogCargosEscaneados = true;
                this.cargarCargosEscaneados();
            },

            cargarCargosEscaneados() {
                if (!this.ordenSeleccionada) return;

                this.loadingCargosEscaneados = true;
                axios.get('api/deposito/apelacion/getCargosEscaneadosPorOrden', {
                    params: { nro_orden: this.ordenSeleccionada.NRO_ORDEN }
                })
                    .then(response => {
                        this.cargosEscaneados = response.data.cargos || [];
                    })
                    .catch(() => {
                        this.$store.commit('util/showSnackbar', { text: 'Error al cargar los cargos escaneados.', color: 'error' }, { root: true });
                    })
                    .finally(() => {
                        this.loadingCargosEscaneados = false;
                    });
            },

            abrirEscaneado(item) {
                if (!item.URL_ESCANEADO) {
                    this.$store.commit('util/showSnackbar', { text: 'No hay URL disponible para este cargo.', color: 'warning' }, { root: true });
                    return;
                }
                window.open(item.URL_ESCANEADO, '_blank');
            },

            descargarCargosEscaneadosPdf() {
                if (!this.ordenSeleccionada || this.cargosEscaneadosFiltrados.length === 0) return;

                const ids = this.cargosEscaneadosFiltrados.map(c => c.ID_NOTIFICACION_DOCUMENTOS);
                this.descargandoCargosPdf = true;
                axios.get('api/deposito/apelacion/descargarCargosEscaneadosPdf', {
                    params: {
                        nro_orden: this.ordenSeleccionada.NRO_ORDEN,
                        ids: ids
                    },
                    responseType: 'blob'
                })
                    .then(response => {
                        const blobUrl = URL.createObjectURL(new Blob([response.data], { type: 'application/pdf' }));
                        const link = document.createElement('a');
                        link.href = blobUrl;
                        link.download = 'cargos-' + this.ordenSeleccionada.NRO_ORDEN + '.pdf';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        URL.revokeObjectURL(blobUrl);
                    })
                    .catch(error => {
                        let mensaje = 'No se pudo generar el PDF combinado.';
                        if (error.response && error.response.status === 404) {
                            mensaje = 'No se encontraron cargos escaneados para generar el PDF.';
                        }
                        this.$store.commit('util/showSnackbar', { text: mensaje, color: 'error' }, { root: true });
                    })
                    .finally(() => {
                        this.descargandoCargosPdf = false;
                    });
            },

            buildXml(data) {
                const escape = (val) => String(val === null || val === undefined ? '' : val)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');

                const items = data.map(row => {
                    return `<item>`
                        + `<orden>${escape(row.orden)}</orden>`
                        + `<expediente>${escape(row.expediente)}</expediente>`
                        + `<tipo>${escape(row.tipo)}</tipo>`
                        + `<papeleta>${escape(row.papeleta)}</papeleta>`
                        + `<placa>${escape(row.placa)}</placa>`
                        + `<dirigido>${escape(row.dirigido)}</dirigido>`
                        + `<nombre>${escape(row.nombre)}</nombre>`
                        + `<direccion>${escape(row.direccion)}</direccion>`
                        + `<distrito>${escape(row.distrito)}</distrito>`
                        + `<numero>${escape(row.numero)}</numero>`
                        + `</item>`;
                }).join('');

                return `<items>${items}</items>`;
            }

        }
    };

</script>

<style scoped>
</style>
