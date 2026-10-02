<template>
    <div class="page_wrap_vue pa-3">
        <div class="component-wrap">
            <v-card class="mt-3">
                <v-card-title>
                    <v-icon>mdi-inbox</v-icon>Bandejas asignadas
                </v-card-title>
                <v-card-text>
                    <table v-if="data.length>0" border="1" width="100%" cellspacing="0" cellpadding="0"
                        class="mt-3">
                        <thead>
                          <tr>
                            <td></td>
                            <!-- <td colspan="2" class="text-center font-weight-bold" style="background-color:#ECEFF1">ENVIADOS</td> -->
                            <td colspan="3" class="text-center font-weight-bold" style="background-color:#B0BEC5">DERIVADOS</td>                            
                          </tr>
                          <tr>
                            <td class="font-weight-bold" style="width:450px">GERENCIA</td>
                            <!-- <td class="text-center">EMIIDO</td>
                            <td class="text-center">RECIBIDO</td> -->
                            <!-- <td class="text-center">NO LEIDO</td> -->
                            <td class="text-center">RECIBIDO</td>
                            <td class="text-center">ATENDIDO</td>
                          </tr>                            
                        </thead>

                        <tbody>
                            <tr v-for="item in data" :key="item.gerencia">
                                <td class="caption text-uppercase">{{ item.gerencia }}</td>
                                <!-- <td class="text-center caption">{{ item.emitido_rem }}</td>
                                <td class="text-center caption">{{ item.recibido_rem }}</td>      -->
                                <!-- <td class="text-center caption">{{ item.no_leido_des }}</td> -->
                                <td class="text-center caption">{{ item.recibido_des }}</td>
                                <td class="text-center caption">{{ item.atendido_des }}</td>                                                                                         
                            </tr>                            
                        </tbody>
                    </table>

                    <v-alert class="mt-2" dense type="info" v-else>
                        No hay resultados para su busqueda.
                    </v-alert>
                </v-card-text>
            </v-card>
        </div>
    </div>
</template>

<script>
    import {
        mapGetters
    } from 'vuex';
    export default {
        data() {
            return {
                data: []
            }
        },
        computed: {
            ...mapGetters({             
                getAreaId: "auth/getAreaId",
            }),
            area_id: {
                get() {
                    return this.getAreaId;
                },
                set(value) {
                    this.$store.commit("auth/setAreaId", value, {
                        root: true
                    });
                }
            },
        },
        mounted() {
            this.estadosBandejas();
            this.bandejas();
        },
        methods: {

            estadosBandejas() {

                axios.post('api/tramite/bandeja/resumen')
                    .then(response => {
                        this.data = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            bandejas() {

                axios.get('api/tramite/bandeja')
                    .then(response => {
                        this.$store.commit('auth/setBandejas', response.data, {
                            root: true
                        })

                        this.$store.commit('auth/setAreaId', response.data[0].id, {
                                root: true
                            })
                    })
                    .catch(e => {
                        console.log(e)
                    })
            }
        },

    };
</script>

<style scoped>
</style>