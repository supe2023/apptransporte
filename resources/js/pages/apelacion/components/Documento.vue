<template>
    <span>
        <v-btn v-if="item && item.tipo_documento.ind_formato=='S'" text color="red" class="ma-2 white--text" small
            @click="verDocumento(item)">
            Doc.
            <v-icon right dark>
                mdi-file-pdf-outline
            </v-icon>
        </v-btn>
        <v-btn v-if="item && item.tipo_documento.ind_formato=='S' && item.tipo_documento_id=='003' || item.tipo_documento_id=='005' || item.tipo_documento_id=='006' || item.tipo_documento_id =='007' || item.tipo_documento_id == '008'" text color="blue" class="ma-2 white--text" small
            @click="verCargo(item)">
            Carg.
            <v-icon right dark>
                mdi-file-pdf-outline
            </v-icon>
        </v-btn>
        <v-btn v-if="mostrarBotonInforme(item)" text color="success" class="ma-2 white--text" small
            @click="verInforme(item)">
            Inf.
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
            verInforme(item) {
                window.open(`${baseURL}` + '/reporte/apelacion/informe/' + this.item.numero_emision);
            },
            mostrarBotonInforme(item) {
                if (!item || !item.tipo_documento || item.tipo_documento.ind_formato !== 'S') {
                    return false;
                }
                
                const fechaLimite = new Date('2026-01-12');
                const fechaActual = new Date();
                
                // A partir del 12/01/2026, solo mostrar para tipos 003 y 005
                if (fechaActual >= fechaLimite) {
                    return item.tipo_documento_id === '003' || item.tipo_documento_id === '005';
                }
                
                // Antes del 12/01/2026, mostrar para tipos 003, 005, 006, 007, 008
                return item.tipo_documento_id === '003' || 
                       item.tipo_documento_id === '005' || 
                       item.tipo_documento_id === '006' || 
                       item.tipo_documento_id === '007' || 
                       item.tipo_documento_id === '008';
            }
        }
    }
</script>

<style lang="scss" scoped>

</style>
