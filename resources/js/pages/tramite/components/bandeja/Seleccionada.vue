<template>
    <div>
        <v-chip label dark color="black" @click="showBandejas()">Bandeja seleccionada:
            {{ (getBandeja)?getBandeja.descripcion:''  }}</v-chip>


        <v-dialog :value="dialog" max-width="600px" persistent>

            <v-card>
                <v-card-title>
                    <span>Bandejas disponibles</span>
                </v-card-title>
                <v-card-text>
                    
                    <v-radio-group v-model="area_id" :mandatory="false">
                        <v-radio v-for="bandeja in getBandejas" :key="bandeja.id" :value="bandeja.id"
                            color="entidad">
                            <template v-slot:label>
                                <div>
                                    <strong class="black--text">{{bandeja.descripcion}}</strong>
                                </div>
                            </template>
                        </v-radio>
                    </v-radio-group>
                      
                </v-card-text>
                <v-divider></v-divider>
                <v-card-actions>
                    <v-btn depressed outlined @click="close()">Cerrar</v-btn>
                </v-card-actions>

            </v-card>

        </v-dialog>
    </div>
</template>

<script>
    import {
        mapGetters
    } from 'vuex';
    export default {        
        data() {
            return {
                data: [],
                dialog: false
            }
        },
        computed: {
            ...mapGetters({
                getBandeja: "auth/getBandeja",
                getBandejas: "auth/getBandejas",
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
        methods: {
            showBandejas() {
                this.bandejas();
                this.dialog = true                
            },
            bandejas() {

                axios.get('api/tramite/bandeja')
                    .then(response => {
                        this.$store.commit('auth/setBandejas', response.data, {
                            root: true
                        })
                                                
                        if (!this.getAreaId) {
                            this.$store.commit('auth/setAreaId', response.data[0].id, {
                                root: true
                            })
                        }
                        
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            close(){
                this.$emit('load')
                this.dialog=false
            }
        },
    }    
</script>

<style lang="scss" scoped>

</style>