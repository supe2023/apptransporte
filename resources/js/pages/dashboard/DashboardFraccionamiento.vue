<template>
    <v-container grid-list-md text-xs-center class="pa-1">


        <v-tabs color="deep-purple accent-4" v-model="tab">
            <v-tab key="tab1" @change="initDashboard">Fraccionamiento</v-tab>
        </v-tabs>

        <v-tabs-items v-model="tab">
            <v-tab-item key="tab1">
                <v-card>
                    <v-card-text>
                        <v-row>
                            <v-col cols="3" class="p-0">
                                <v-select v-model="filters.periodo" :items="periodos" label="Periodo" outlined dense
                                    hide-details @change="initDashboard">
                                </v-select>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>De las solicitudes registrados</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <table v-if="data.sol_data.data.length>0" border="1" width="100%"
                                            cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="font-weight-bold" style="width:100px">
                                                        Descripción
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Ordinario
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Coactivo
                                                    </th>
                                                    <th class="font-weight-black  text-center font-weight-bold">
                                                        Total
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="(item,index) in data.sol_data.data" :key="index">
                                                    <td class="caption text-uppercase">{{ item.estado }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle(item,2)">{{ item.ordinario }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle(item,1)">{{ item.coactivo }}</td>
                                                    <td class="text-center caption font-weight-bold"
                                                        @click="getDashboardDetalle(item,null)">
                                                        {{ item.total }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="caption text-uppercase font-weight-bold">TOTAL</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.sol_data.sol_ordinario }}</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.sol_data.sol_coactivo }}</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.sol_data.sol_total }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <v-alert class="mt-2" dense type="info" v-else>
                                            No hay resultados para su busqueda.
                                        </v-alert>

                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>De los fraccionamientos aprobados</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <table v-if="data.frac_data.data.length>0" border="1" width="100%"
                                            cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="font-weight-bold">
                                                        Descripción
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Ordinario
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Coactivo
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Total
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Recaudación
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="(item,index) in data.frac_data.data" :key="index">
                                                    <td class="caption text-uppercase">{{ item.estado }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle(item,2)">{{ item.ordinario }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle(item,1)">{{ item.coactivo }}</td>
                                                    <td class="text-center caption font-weight-bold"
                                                        @click="getDashboardDetalle(item,null)">{{ item.cantidad }}</td>
                                                    <td class="text-right caption">{{ item.recaudacion }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="caption text-uppercase font-weight-bold">TOTAL</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.frac_data.frac_ordinario }}</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.frac_data.frac_coactivo }}</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.frac_data.frac_cantidad }}</td>
                                                    <td class="text-right caption font-weight-bold">
                                                        {{ data.frac_data.frac_recaudacion }}</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <v-alert class="mt-2" dense type="info" v-else>
                                            No hay resultados para su busqueda.
                                        </v-alert>

                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="3" class="p-0">
                                <v-select clearable hide-details class="ml-1" v-model="filters.ind_coactivo"
                                    :items="tipo_fraccionamiento" label="Tipo solicitud" outlined dense
                                    item-text="descripcion" item-value="id" @change="initDashboard">
                                </v-select>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>Fraccionamientos</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <table v-if="data.pormes_data.data.length>0" border="1" width="100%"
                                            cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="font-weight-bold">
                                                        Mes
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Solicitues
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Atendidos
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        Rechazados
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="(item,index) in data.pormes_data.data" :key="index">
                                                    <td class="caption text-uppercase">{{ item.mes }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle(item,3)">{{ item.ingreso }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle(item,4)">{{ item.atendidos }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle(item,5)">{{ item.rechazados }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="caption text-uppercase font-weight-bold">TOTAL</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.pormes_data.pormes_ingresados }}</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.pormes_data.pormes_atendidos }}</td>
                                                    <td class="text-center caption font-weight-bold">
                                                        {{ data.pormes_data.pormes_rechazados }}</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <v-alert class="mt-2" dense type="info" v-else>
                                            No hay resultados para su busqueda.
                                        </v-alert>

                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>Solicitudes vs Atenciones</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <div id="main" v-bind:style="{width:['100%'],height:[`600px`]}"
                                            style="margin-top:5px"></div>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>

                    </v-card-text>
                </v-card>
            </v-tab-item>
        </v-tabs-items>

        <v-dialog v-model="showLoader" persistent width="300">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                </v-card-text>
            </v-card>
        </v-dialog>

        <v-dialog v-model="showDashboardDetalle" scrollable max-width="98wv">
            <v-card>
                <v-row no-gutters>
                    <v-col cols="12" class="d-flex justify-space-between align-center">
                        <h3>Detalle ({{ dataDashboardDetalle.length }})</h3>
                        <v-btn @click="exportar()" color="green" dark>
                            exportar
                            <v-icon right dark>mdi-file-excel</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
                    <v-divider></v-divider>
                    <v-card-text style="height: 400px;padding:0px">
                        <table v-if="dataDashboardDetalle.length > 0" border="1" cellspacing="0" cellpadding="0"
                            class="mt-3" width="100%">
                            <thead>
                                <tr>
                                    <th class="text-center" style="widht:8px">
                                        NRO
                                    </th>
                                    <th class="text-center">
                                        ACCIONES
                                    </th>
                                    <th class="text-center">
                                        FECHA
                                    </th>
                                    <th class="text-center">
                                        SOLICITANTE
                                    </th>
                                    <th class="text-center">
                                        PLACA
                                    </th>
                                    <th class="text-center">
                                        PAPELETA
                                    </th>
                                    <th class="text-center">
                                        EXP. COACTIVO
                                    </th>
                                    <th class="text-center">
                                        ESTADO
                                    </th>
                                    <th class="text-center">
                                        ESTADO / SITUACION
                                    </th>
                                    <th>CANCELADO/TOTAL</th>
                                </tr>
                            </thead>
                            <tbody style="font-size:0.7rem !important">
                                <tr v-for="(item,index) in dataDashboardDetalle" :key="index">
                                    <td class="text-center">
                                        {{ index+1 }}
                                    </td>
                                    <td>
                                        <v-btn v-if="item.id_reclamo!=null" text color="red" class="ma-2 white--text"
                                            small @click="verFormatoResolucion(item)">
                                            ver res.
                                            <v-icon right dark>
                                                mdi-file-pdf-outline
                                            </v-icon>
                                        </v-btn>
                                        <v-btn v-if="item.id_resolucion_perdida!=null" text color="red"
                                            class="ma-2 white--text" small @click="verFormatoResolucionPerdida(item)">
                                            ver res. per.
                                            <v-icon right dark>
                                                mdi-file-pdf-outline
                                            </v-icon>
                                        </v-btn>
                                    </td>
                                    <td class="text-center">
                                        {{ item.fecha_formateado }}
                                    </td>
                                    <td>{{ item.dni }}-{{ item.solicitante }}<br>
                                        {{ item.celular }}-{{ item.correo }}
                                    </td>
                                    <td class="text-center">
                                        {{ item.placa }}
                                    </td>
                                    <td class="text-center">
                                        {{ item.papeleta }}
                                    </td>
                                    <td class="text-center">
                                        {{ item.nro_expediente }}
                                    </td>
                                    <td class="text-center">
                                        {{ item.estado.descripcion }}
                                    </td>
                                    <td class="text-center">
                                        {{ (item.papeleta_estado)?item.papeleta_estado.estado+' / '+item.papeleta_estado.movimiento:'' }}
                                    </td>
                                    <td>
                                        {{ (item.detalle_pago)?'cuotas '+item.detalle_pago.cuotas_pagadas+' / '+item.detalle_pago.cuotas_total:'' }}<br>
                                        {{ (item.detalle_pago)?'monto '+item.detalle_pago.monto_pagadas+' / '+item.detalle_pago.monto_total:'' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </v-card-text>
                    <v-divider></v-divider>
                    <v-card-actions>
                        <v-btn color="entidad" text @click="showDashboardDetalle = false">Cerrar</v-btn>
                    </v-card-actions>
            </v-card>
        </v-dialog>

    </v-container>
</template>

<script>
    export default {
        data() {
            return {
                size: 45,
                tab: null,
                chart: null,
                menuFechaDesde: false,
                menuFechaHasta: false,
                periodoMin: null,
                periodoMax: null,
                heightDefault: '250',
                heightChart: 0,
                showLoader: false,
                showDashboardDetalle: false,
                data: {
                    frac_data: {
                        data: []
                    },
                    pormes_data: {
                        data: []
                    },
                    sol_data: {
                        data: []
                    },
                },
                filters: {
                    periodo: null,
                    ind_coactivo: null,
                },
                dataDashboardDetalle: [],
                periodos: [],
                dialogDetalleMontoDeposito: false,
                id_deposito: null,
                tipo_fraccionamiento: [{
                        id: null,
                        descripcion: 'TODOS'
                    },
                    {
                        id: '2',
                        descripcion: 'ORDINARIO'
                    },
                    {
                        id: '1',
                        descripcion: 'COACTIVO'
                    },
                ],
                meses: [{
                    id: '1',
                    descripcion: 'ENERO'
                }, {
                    id: '2',
                    descripcion: 'FEBRERO'
                }, {
                    id: '3',
                    descripcion: 'MARZO'
                }, {
                    id: '4',
                    descripcion: 'ABRIL'
                }, {
                    id: '5',
                    descripcion: 'MAYO'
                }, {
                    id: '6',
                    descripcion: 'JUNIO'
                }, {
                    id: '7',
                    descripcion: 'JULIO'
                }, {
                    id: '8',
                    descripcion: 'AGOSTO'
                }, {
                    id: '9',
                    descripcion: 'SETIEMBRE'
                }, {
                    id: '10',
                    descripcion: 'OCTUBRE'
                }, {
                    id: '11',
                    descripcion: 'NOVIEMBRE'
                }, {
                    id: '12',
                    descripcion: 'DICIEMBRE'
                }],
                mesest: [{
                    id: '%',
                    descripcion: 'TODOS'
                }, {
                    id: '1',
                    descripcion: 'ENERO'
                }, {
                    id: '2',
                    descripcion: 'FEBRERO'
                }, {
                    id: '3',
                    descripcion: 'MARZO'
                }, {
                    id: '4',
                    descripcion: 'ABRIL'
                }, {
                    id: '5',
                    descripcion: 'MAYO'
                }, {
                    id: '6',
                    descripcion: 'JUNIO'
                }, {
                    id: '7',
                    descripcion: 'JULIO'
                }, {
                    id: '8',
                    descripcion: 'AGOSTO'
                }, {
                    id: '9',
                    descripcion: 'SETIEMBRE'
                }, {
                    id: '10',
                    descripcion: 'OCTUBRE'
                }, {
                    id: '11',
                    descripcion: 'NOVIEMBRE'
                }, {
                    id: '12',
                    descripcion: 'DICIEMBRE'
                }],
                mesest1: [{
                    id: '%',
                    descripcion: 'TODOS'
                }, {
                    id: '1',
                    descripcion: 'ENERO'
                }, {
                    id: '2',
                    descripcion: 'FEBRERO'
                }, {
                    id: '3',
                    descripcion: 'MARZO'
                }, {
                    id: '4',
                    descripcion: 'ABRIL'
                }, {
                    id: '5',
                    descripcion: 'MAYO'
                }, {
                    id: '6',
                    descripcion: 'JUNIO'
                }, {
                    id: '7',
                    descripcion: 'JULIO'
                }, {
                    id: '8',
                    descripcion: 'AGOSTO'
                }, {
                    id: '9',
                    descripcion: 'SETIEMBRE'
                }, {
                    id: '10',
                    descripcion: 'OCTUBRE'
                }, {
                    id: '11',
                    descripcion: 'NOVIEMBRE'
                }, {
                    id: '12',
                    descripcion: 'DICIEMBRE'
                }]

            };
        },

        mounted() {
            this.periodos = this.getNumbers(2019, new Date().getFullYear() + 1)
            this.filters.periodo = parseInt(moment(Date.now()).format("YYYY"))
            this.filters.mes = moment(Date.now()).format("M")
            this.initDashboard();
        },
        methods: {
            getNumbers: function (start, stop) {
                return new Array(stop - start).fill(start).map((n, i) => n + i);
            },
            showDetalleMontoDeposito(item) {
                if (item.id_deposito) {
                    this.id_deposito = item.id_deposito
                    this.dialogDetalleMontoDeposito = true
                } else {
                    alert('No tiene número de ID DEPOSITO')
                }
            },
            async initChart() {
                window.addEventListener("resize", this.resiseChart);
            },
            async initDashboard() {
                await this.getFraccionamiento();
                // this.initChart();
            },
            async getFraccionamiento() {
                this.showLoader = true
                axios.post('api/dashboard/fraccionamiento', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.data = response.data
                        this.showGra();
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            verFormatoResolucion(item) {
                window.open(`${baseURL}` + '/reporte/fraccionamiento/fraccionamiento-resolucion/' + item.id);
            },
            verFormatoResolucionPerdida(item) {
                window.open(`${baseURL}` + '/reporte/fraccionamiento/fraccionamiento-resolucion-perdida/' + item.id);
            },
            async showGra() {

                const self = this;

                self.chart = null;

                self.chart = echarts.init(document.getElementById("main"));

                var option = {
                    legend: {
                        data: ['Solicitados', 'Atenciones', 'Rechazados']
                    },
                    grid: {
                        top: "10%",
                        left: "3%",
                        right: "4%",
                        bottom: "2%",
                        containLabel: true
                    },
                    xAxis: {
                        type: "value",
                        boundaryGap: [0, 0.01]
                    },
                    yAxis: {
                        type: "category",
                        inverse: true,
                        data: self.data.labels,
                        axisLabel: {
                            fontSize: 9,
                            //rotate:70
                        }
                    },
                    series: [{
                            name: "Solicitados",
                            type: "bar",
                            //barWidth: 17,
                            itemStyle: {
                                color: 'blue'
                            },
                            data: self.data.ingresos,
                            label: {
                                normal: {
                                    show: true,
                                    position: "center",
                                    verticalAlign: 'middle',
                                    position: 'right',
                                }
                            }
                        },
                        {
                            name: "Atenciones",
                            type: "bar",
                            //barWidth: 17,
                            itemStyle: {
                                color: 'green'
                            },
                            data: self.data.atendidos,
                            label: {
                                normal: {
                                    show: true,
                                    position: "center",
                                    verticalAlign: 'middle',
                                    position: 'right',
                                }
                            }
                        },
                        {
                            name: "Rechazados",
                            type: "bar",
                            //barWidth: 17,
                            itemStyle: {
                                color: 'red'
                            },
                            data: self.data.rechazados,
                            label: {
                                normal: {
                                    show: true,
                                    position: "center",
                                    verticalAlign: 'middle',
                                    position: 'right',
                                }
                            }
                        },
                    ]
                };

                self.chart.setOption(option);
            },
            getDashboardDetalle(item, indicador) {

                this.showLoader = true
                const self = this
                self.filters.estado_id = item.estado_id
                self.filters.indicador = indicador
                self.filters.mes = item.id

                let data = {
                    periodo: self.filters.periodo,
                    estado_id: item.estado_id,
                    indicador: indicador,
                    mes: item.id,
                    ind_coactivo: self.filters.ind_coactivo
                }
                console.log(data);
                axios.post('api/dashboard/detalleFraccionamiento', data)
                    .then(response => {
                        this.showLoader = false
                        self.showDashboardDetalle = true
                        self.dataDashboardDetalle = response.data
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            resiseChart(e) {
                const self = this;
                self.chart.resize();
            },
            exportar() {
                let mes = null
                let indicador = null
                let estado_id = null

                if (this.filters.mes) {
                    mes = this.filters.mes
                }
                if (this.filters.indicador) {
                    indicador = this.filters.indicador
                }
                if (this.filters.estado_id) {
                    estado_id = this.filters.estado_id
                }

                window.open(
                    `${baseURL}/exportarFraccionamiento?periodo=${this.filters.periodo}&mes=${mes}&estado_id=${estado_id}&indicador=${indicador}`
                );
            },
        }
    };
</script>

<style scoped>
    td {
        border: 1px solid #A4A4A4;
    }
</style>