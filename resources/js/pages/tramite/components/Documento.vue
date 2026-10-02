<template>
    <span>
        <v-btn v-if="item && item.tipo_documento.ind_formato=='S'" text color="red" class="ma-2 white--text" small
            @click="verDocumento(item)">
            Doc.
            <v-icon right dark>
                mdi-file-pdf-outline
            </v-icon>
        </v-btn>
        <v-btn v-if="item && item.tipo_documento.ind_formato=='S' && item.tipo_documento_id=='003'" text color="blue" class="ma-2 white--text" small
            @click="verCargo(item)">
            Carg.
            <v-icon right dark>
                mdi-file-pdf-outline
            </v-icon>
        </v-btn>    
    </span>
</template>

<script>
    export default {
        props: ['item'],
        methods: {
            verDocumento(item) {
                window.open(`${baseURL}` + '/reporte/apelacion/remito/' + this.item.numero_emision);
            },
            verCargo(item) {
                window.open(`${baseURL}` + '/reporte/apelacion/cargo/' + this.item.numero_emision);
            },            
        }
    }
</script>

<style lang="scss" scoped>

</style>