<template>
    <div>
        <v-card>

            <v-card-text>

                 <v-row class="mt-1">
                    <v-col cols="3" class="pt-0">
                        <v-card>
                            <v-card-text>
                                Cantidad de solicitudes <strong>{{ solicitudes }}</strong>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="3" class="pt-0">
                        <v-card>
                            <v-card-text>
                                Cantidad de resoluciones <strong>{{ resoluciones }}</strong>
                            </v-card-text>
                        </v-card>
                    </v-col>
                     <v-col cols="12" sm="2">
                        <v-btn class="ml-1" color="entidad" dark @click="consultar">Buscar</v-btn>
                    </v-col>
                </v-row>

                <v-row no-gutters>
                    <!-- <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Placa" v-model="filters.placa" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="Papeleta"
                            v-model="filters.papeleta" @keyup.enter="consultar"></v-text-field>
                    </v-col> -->
                    <v-col cols="12" sm="1">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="DNI"
                            v-model="filters.dni" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Solicitante"
                            v-model="filters.solicitante" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="1">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Placa"
                            v-model="filters.placa" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Papeleta"
                            v-model="filters.papeleta" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-menu v-model="menuFechaDesde" :close-on-content-click="false" :nudge-right="40" lazy
                            transition="scale-transition" offset-y full-width min-width="290px">
                            <template v-slot:activator="{ on }">
                                <v-text-field class="ml-1"  v-model="filters.fecha_desde" label="Fecha desde"
                                     readonly v-on="on" outlined dense clearable
                                    hide-details></v-text-field>
                            </template>
                            <v-date-picker v-model="filters.fecha_desde" no-title scrollable :min="periodoMin"
                                :max="periodoMax" @input="menuFechaDesde = false"></v-date-picker>
                        </v-menu>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-menu v-model="menuFechaHasta" :close-on-content-click="false" :nudge-right="40" lazy
                            transition="scale-transition" offset-y full-width min-width="290px">
                            <template v-slot:activator="{ on }">
                                <v-text-field class="ml-1"  v-model="filters.fecha_hasta" label="Fecha hasta"
                                     readonly v-on="on" outlined dense clearable
                                    hide-details></v-text-field>
                            </template>
                            <v-date-picker v-model="filters.fecha_hasta" no-title scrollable :min="filters.fecha_desde"
                                :max="periodoMax" @input="menuFechaHasta = false">
                            </v-date-picker>
                        </v-menu>
                    </v-col>
                     <v-col cols="12" sm="2">
                     <v-select clearable hide-details class="ml-1"  v-model="filters.estado_id" :items="estados" label="Estados" outlined
                                    dense item-text="descripcion" item-value="id">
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
                        <th>Tipo</th>
                        <th>Solicitante</th>
                        <th>Placa</th>
                        <th>Papeleta</th>
                        <th>Estado</th>
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index) in items" :key="item.id_deposito">
                        <td>{{ index+1 }}</td>
                        <td>
                            <v-btn text color="green" class="ma-2 white--text" small
                                @click="validarFraccionamiento(item)">
                                Adjuntos
                                <v-icon right dark>
                                    mdi-file-multiple
                                </v-icon>
                            </v-btn>
                            <!-- <v-btn text color="red" class="ma-2 white--text" small
                                @click="verFormatoResolucion(item)">
                                ver formato res.
                                <v-icon right dark>
                                    mdi-file-pdf-outline
                                </v-icon>
                            </v-btn> -->
                        </td>
                        <td>{{ item.fecha_formateado }}</td>
                        <td>{{ (item.ind_coactivo)?'coactivo':'' }}</td>
                        <td>{{ item.dni }}-{{ item.solicitante }}<br>
                            {{ item.celular }}-{{ item.correo }}
                        </td>
                        <td> {{ item.placa }}</td>
                        <td> {{ item.papeleta }}</td>
                        <td>{{ (item.estado)?item.estado.descripcion:'' }}</td>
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
                <v-card-text class="pb-0">

                    <v-form v-model="validForm" ref="form" lazy-validation>
                        <v-row>
                            <v-col cols="12">
                                <h3><strong>Arhivos</strong></h3>

                                <a v-for="item in item.fraccionamiento_file" :key="item.id"
                                    :href="`/apictc/storage/app/public/fraccionamiento/${item.id_fraccionamiento}/${item.nombre}`"
                                    target="_black">{{ item.nombre }}<br></a>
                            </v-col>
                        </v-row>
                        <v-row>
                            <v-col cols="12">
                                <v-text-field v-model="expediente" label="N° de expediente de trámite " outlined dense
                                    :rules="rules"></v-text-field>
                            </v-col>
                        </v-row>

                    </v-form>
                </v-card-text>
                <v-card-actions>
                    <v-btn class="mt-1" @click="dialogValidarFraccionar=false" color="entidad" dark>Cerrar</v-btn>
                    <v-btn class="mt-1" @click="confirmarFraccionamiento" color="entidad" dark>CONFIRMAR
                    </v-btn>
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
                menuFechaDesde: false,
                menuFechaHasta: false,
                rules: [v => !!v || "Campo requerido."],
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
                expediente: null,
                periodoMax: moment(Date.now()).format("YYYY-MM-DD"),
                periodoMin: moment(Date.now()).format("YYYY") + "-01-01",
                solicitudes: 0,
                resoluciones: 0,
                estados: [
                    {id:45,descripcion:'PARA EVALULAR'},
                    {id:47,descripcion:'APROBADO'},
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
        },
        computed: {},
        mounted() {
            this.consultar()
        },
        methods: {
            consultar() {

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
                }
                axios.get('api/deposito/fraccionamiento', {
                        params: params
                    })
                    .then(response => {
                        // console.log(response)
                        this.showLoader = false
                        this.data = response.data.data.data
                        this.total = response.data.data.total
                        this.solicitudes = response.data.solicitudes
                        this.resoluciones = response.data.resoluciones
                    })
                    .catch(error => {
                        this.showLoader = false
                    })
            },
            validarFraccionamiento(value) {
                this.item = value
                this.dialogValidarFraccionar = true
            },
            confirmarFraccionamiento() {

                let self = this;

                if (self.$refs.form.validate()) {
                    alert('Expediente registrado Correctamente ' + this.expediente)
                }

            },
            verFormatoResolucion(item) {
                window.open(`${baseURL}` + '/reporte-fraccionamiento-resolucion/' + item.id);
            },

        }
    };
</script>

<style scoped>
</style>