<template>
    <v-container grid-list-md text-xs-center class="pa-1">


        <v-tabs color="deep-purple accent-4" v-model="tab">
            <v-tab key="tab1" @change="initDashboard">VEHICULOS INTERNADOS Y LIBERADOS</v-tab>
            <v-tab key="tab2" @change="initDashboardReca">RECAUDACIÓN</v-tab>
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
                                            <v-toolbar-title>I. Vehículos Internados</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <table v-if="dataVehIng.data.length>0" border="1" width="100%" cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="font-weight-bold" style="width:100px">
                                                        MES
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        A
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        P
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        B
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        VM
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        AC
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        RAS
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        OTR
                                                    </th>
                                                    <th class="font-weight-black  text-center font-weight-bold">
                                                        TOT
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="item in dataVehIng.data" :key="item.mes">
                                                    <td class="caption text-uppercase">{{ item.mes }}</td>
                                                    <td class="text-center caption">{{ item.A }}</td>
                                                    <td class="text-center caption">{{ item.P }}</td>
                                                    <td class="text-center caption">{{ item.B }}</td>
                                                    <td class="text-center caption">{{ item.VM }}</td>
                                                    <td class="text-center caption">{{ item.AC }}</td>
                                                    <td class="text-center caption">{{ item.RAS }}</td>
                                                    <td class="text-center caption">{{ item.OTROS }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDetalleVehIngTipVeh(item.id)">
                                                        {{ item.total }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="8" class="font-weight-black text-center caption font-weight-bold">
                                                        VEHÍCULOS
                                                        INTERNADOS
                                                    </td>
                                                    <td class="font-weight-black  text-center caption font-weight-bold">
                                                        {{ dataVehIng.total}}
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>

                                        <v-alert class="mt-2" dense type="info" v-else>
                                            No hay resultados para su busqueda.
                                        </v-alert>

                                        <table v-if="dataVehIngDiaTipVeh.data.length>0" border="1" width="100%"
                                            cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th colspan="9">MES {{ filters.mes }}</th>
                                                </tr>
                                                <tr>
                                                    <th class="font-weight-bold" style="width:100px">
                                                        TIP. VEH.
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        A
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        P
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        B
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        VM
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        AC
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        RAS
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        OTR
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        TOT
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="item in dataVehIngDiaTipVeh.data" :key="item.tipovehiculo">
                                                    <td class="caption text-uppercase">{{ item.tipovehiculo }}</td>
                                                    <td class="text-center caption">{{ item.A }}</td>
                                                    <td class="text-center caption">{{ item.P }}</td>
                                                    <td class="text-center caption">{{ item.B }}</td>
                                                    <td class="text-center caption">{{ item.VM }}</td>
                                                    <td class="text-center caption">{{ item.AC }}</td>
                                                    <td class="text-center caption">{{ item.RAS }}</td>
                                                    <td class="text-center caption">{{ item.OTROS }}</td>
                                                    <td class="text-center caption"  @click="getDashboardDetalle('xmesxdiaxtipvehingresados',item.tipovehiculo_id)">{{ item.total }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="8" class="font-weight-black text-center caption font-weight-bold">
                                                        VEHÍCULOS
                                                        INTERNADOS
                                                    </td>
                                                    <td class="font-weight-black text-center caption font-weight-bold">
                                                        {{ dataVehIngDiaTipVeh.total}}</td>
                                                </tr>

                                            </tbody>
                                        </table>

                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>Vehículos Internados</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <div id="main3" v-bind:style="{width:['100%'],height:[`300px`]}"
                                            style="margin-top:5px"></div>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>II. Vehículos Liberados</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <table v-if="dataVehRet.data.length>0" border="1" width="100%" cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="font-weight-bold">
                                                        MES
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        pa
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        ene
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        feb
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        mar
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        abr
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        may
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        jun
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        jul
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        ago
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        set
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        oct
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        nov
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        dic
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        tot
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="item in dataVehRet.data" :key="item.mes">
                                                    <td class="caption text-uppercase">{{ item.mes }}</td>
                                                    <td class="text-center caption">{{ item.pa }}</td>
                                                    <td class="text-center caption">{{ item.enero }}</td>
                                                    <td class="text-center caption">{{ item.febrero }}</td>
                                                    <td class="text-center caption">{{ item.marzo }}</td>
                                                    <td class="text-center caption">{{ item.abril }}</td>
                                                    <td class="text-center caption">{{ item.mayo }}</td>
                                                    <td class="text-center caption">{{ item.junio }}</td>
                                                    <td class="text-center caption">{{ item.julio }}</td>
                                                    <td class="text-center caption">{{ item.agosto }}</td>
                                                    <td class="text-center caption">{{ item.setiembre }}</td>
                                                    <td class="text-center caption">{{ item.octubre }}</td>
                                                    <td class="text-center caption">{{ item.noviembre }}</td>
                                                    <td class="text-center caption">{{ item.diciembre }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle('retirados',item.id)">
                                                        {{ item.total }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="14" class="font-weight-black text-center caption font-weight-bold">
                                                        VEHÍCULOS LIBERADOS
                                                    </td>
                                                    <td class="font-weight-black text-center caption font-weight-bold">
                                                        {{ dataVehRet.total}}</td>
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
                                            <v-toolbar-title>Vehículos Liberados</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <div id="main4" v-bind:style="{width:['100%'],height:[`300px`]}"
                                            style="margin-top:5px"></div>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="12" sm="6" offset-md="3">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>III. Vehículos en Depósito Internados vs Liberados</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <div id="main6" v-bind:style="{width:['100%'],height:[`350px`]}"
                                            style="margin-top:5px"></div>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="3">
                                <v-select v-model="filters.mes" class="mt-2" label="Mes" outlined dense :items="meses"
                                    item-text="descripcion" item-value="id" @change="getIngRetByMes()"></v-select>
                            </v-col>
                        </v-row>
                        <v-row>
                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>IV. Vehículos Internados por día</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>

                                        <table v-if="dataVehIngDia.data.length>0" border="1" width="100%" cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="text-center font-weight-bold">
                                                        DIA
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        A
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        P
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        B
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        VM
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        AC
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        RAS
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        OTR
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        TOT
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="item in dataVehIngDia.data" :key="item.mes">
                                                    <td class="text-center caption text-uppercase">{{ item.dia }}</td>
                                                    <td class="text-center caption">{{ item.A }}</td>
                                                    <td class="text-center caption">{{ item.P }}</td>
                                                    <td class="text-center caption">{{ item.B }}</td>
                                                    <td class="text-center caption">{{ item.VM }}</td>
                                                    <td class="text-center caption">{{ item.AC }}</td>
                                                    <td class="text-center caption">{{ item.RAS }}</td>
                                                    <td class="text-center caption">{{ item.OTROS }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle('xmesxdiaingresados',item.dia)">
                                                        {{ item.total }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="8" class="font-weight-black text-center caption font-weight-bold">TOTAL
                                                    </td>
                                                    <td class="font-weight-black text-center caption font-weight-bold">
                                                        {{ dataVehIngDia.total}}</td>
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
                                            <v-toolbar-title>V. Vehículos Liberados por día </v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <table v-if="dataVehRetDia.data.length>0" border="1" width="100%" cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="text-center font-weight-bold">
                                                        DIA
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        A
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        P
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        B
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        VM
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        AC
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        RAS
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        OTR
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        TOT
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="item in dataVehRetDia.data" :key="item.mes">
                                                    <td class="text-center caption text-uppercase">{{ item.dia }}</td>
                                                    <td class="text-center caption">{{ item.A }}</td>
                                                    <td class="text-center caption">{{ item.P }}</td>
                                                    <td class="text-center caption">{{ item.B }}</td>
                                                    <td class="text-center caption">{{ item.VM }}</td>
                                                    <td class="text-center caption">{{ item.AC }}</td>
                                                    <td class="text-center caption">{{ item.RAS }}</td>
                                                    <td class="text-center caption">{{ item.OTROS }}</td>
                                                    <td class="text-center caption"
                                                        @click="getDashboardDetalle('xmesxdiaretirados',item.dia)">
                                                        {{ item.total }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="8" class="font-weight-black text-center caption font-weight-bold">TOTAL
                                                    </td>
                                                    <td class="font-weight-black text-center caption font-weight-bold">
                                                        {{ dataVehRetDia.total}}</td>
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

                    </v-card-text>
                </v-card>
            </v-tab-item>
            <v-tab-item key="tab2">
                <v-card>
                    <v-card-text>
                        <v-row>
                            <v-col cols="3" class="p-0">
                                <v-select v-model="filters.periodo" :items="periodos" label="Periodo" outlined dense
                                    hide-details @change="initDashboardReca">
                                </v-select>
                            </v-col>
                        </v-row>

                        <v-row>
                            <v-col cols="12">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>Recaudación según mes</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <div id="main-reca" v-bind:style="{width:['100%'],height:[`350px`]}"
                                            style="margin-top:5px"></div>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                        
                        <v-row>
                            <v-col cols="3" class="p-0">
                                 <v-select hide-details v-model="filters.mes" class="mt-2" label="Mes" outlined dense
                                            :items="mesest" item-text="descripcion" item-value="id" @change="getReca()">
                                        </v-select>
                            </v-col>
                        </v-row>
                       
                        <v-row>
                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>Recaudación Depósito</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>                                                                              
                                        <table v-if="dataRecDep.data.length>0" border="1" width="100%" cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th style="width:100px" class="font-weight-bold">

                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        CANTIDAD
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        GRAVAMEN
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        O.L
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        GUARDIANIA
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        GRUA
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        PAPELETA
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="(item,index)  in dataRecDep.data" :key="index">
                                                    <td class="text-center">TOTAL</td>
                                                    <td class="text-center caption text-uppercase">{{ item.cantidad }}
                                                    </td>
                                                    <td class="text-center caption">{{ item.gravamen }}</td>
                                                    <td class="text-center caption">{{ item.ol }}</td>
                                                    <td class="text-center caption">{{ item.guardiania }}</td>
                                                    <td class="text-center caption">{{ item.grua }}</td>
                                                    <td class="text-center caption">{{ item.papeleta }}</td>
                                                </tr>
                                                <!-- <tr>
                                                    <td class="text-center">REC. CTC</td>
                                                    <td class="text-center">-</td>
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.recaudacion_ctc }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">REC. MUNI</td>
                                                    <td class="text-center">-</td>
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.recaudacion_muni }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">-</td>
                                                    <td class="text-center">TUPA</td>
                                                    <td class="text-center caption text-uppercase">{{ dataRecDep.tupa }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">-</td>
                                                    <td class="text-center">PAPELETA</td>
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.papeleta }}</td>
                                                </tr> -->
                                            </tbody>
                                        </table>

                                        <table v-if="dataRecDep.data2.length>0" border="1" width="100%" class="mt-2" cellspacing="0" cellpadding="0">
                                            <thead>
                                                <tr>
                                                    <th style="width:100px" class="font-weight-bold">

                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        CANTIDAD
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        GRAVAMEN
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        O.L
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        GUARDIANIA
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        GRUA
                                                    </th>
                                                    <th class="text-center font-weight-bold">
                                                        PAPELETA
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="(item,index)  in dataRecDep.data2" :key="index">
                                                    <td class="text-center">{{ item.tipovehiculo }}</td>
                                                    <td class="text-center caption text-uppercase"
                                                        @click="getDashboardDetalle('recaudacion_tipovehiculo',item.tipovehiculo_id)">
                                                        {{ item.cantidad }}</td>
                                                    <td class="text-center caption">{{ item.gravamen }}</td>
                                                    <td class="text-center caption">{{ item.ol }}</td>
                                                    <td class="text-center caption">{{ item.guardiania }}</td>
                                                    <td class="text-center caption">{{ item.grua }}</td>
                                                    <td class="text-center caption">{{ item.papeleta }}</td>
                                                </tr>
                                                <tr v-for="(item,index)  in dataRecDep.data" :key="item.cantidad">
                                                    <td class="font-weight-black text-center">TOTAL</td>
                                                    <td class="font-weight-black text-center caption text-uppercase">{{ item.cantidad }}
                                                    </td>
                                                    <td class="font-weight-black text-center caption">{{ item.gravamen }}</td>
                                                    <td class="font-weight-black text-center caption">{{ item.ol }}</td>
                                                    <td class="font-weight-black text-center caption">{{ item.guardiania }}</td>
                                                    <td class="font-weight-black text-center caption">{{ item.grua }}</td>
                                                    <td class="font-weight-black text-center caption">{{ item.papeleta }}</td>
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
                                            <v-toolbar-title>Recaudación por Participación
                                            </v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>                                                                             
                                        <table border="1" width="100%" v-if="dataRecDep.data.length>0" cellspacing="0" cellpadding="0" class="mt-3">                                            
                                            <tbody>
                                                <tr>
                                                    <td class="text-center">CTC</td>                                                    
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.recaudacion_ctc }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">MUNI</td>                                                    
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.recaudacion_muni }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="font-weight-black text-center caption font-weight-bold">TOTAL
                                                    </td>
                                                    <td class="font-weight-black text-center caption font-weight-bold">
                                                        {{ dataRecDep.total_por_participacion}}</td>
                                                </tr>
                                            </tbody>
                                        </table>   
                                        <v-alert class="mt-2" dense type="info" v-else>
                                            No hay resultados para su busqueda.
                                        </v-alert>                                    
                                    </v-card-text>
                                </v-card>

                                 <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>Recaudación de la Municipalidad del Callao
                                            </v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>                                                                             
                                        <table border="1" width="100%" v-if="dataRecDep.data.length>0" cellspacing="0" cellpadding="0" class="mt-3">                                            
                                            <tbody>                                                
                                                <tr>
                                                    <td class="text-center">REC. MUNI</td>                                                    
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.recaudacion_muni }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">TUPA</td>                                                    
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.tupa }}
                                                    </td>
                                                </tr>
                                                 <tr>
                                                    <td class="text-center">PAPELETA</td>                                                    
                                                    <td class="text-center caption text-uppercase">
                                                        {{ dataRecDep.papeleta  }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="font-weight-black text-center caption font-weight-bold">TOTAL
                                                    </td>
                                                    <td class="font-weight-black text-center caption font-weight-bold">
                                                        {{ dataRecDep.total_mdc}}</td>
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
                            <v-col cols="12" sm="6">
                                <v-card>
                                    <v-card-text>
                                        <v-toolbar color="entidad" dark :height="size">
                                            <v-toolbar-title>Recaudación según tipo vehículo</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <table v-if="dataRecTipVeh.data.length>0" border="1" width="100%" cellspacing="0" cellpadding="0" class="mt-3">
                                            <thead>
                                                <tr>
                                                    <th class="font-weight-bold">
                                                        
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        Tupa
                                                    </th> 
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        Papeleta
                                                    </th>
                                                    <th class="text-center font-weight-bold text-uppercase">
                                                        Total
                                                    </th>                                                   
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="item in dataRecTipVeh.data" :key="item.tipovehiculo">
                                                    <td class="caption text-uppercase">{{ item.tipovehiculo }}</td>
                                                    <td class="text-center caption">{{ item.tupa }}</td>
                                                    <td class="text-center caption">{{ item.papeleta }}</td> 
                                                    <td class="text-center caption">{{ item.total }}</td>                  
                                                </tr>
                                                <tr>
                                                    <td colspan="3" class="font-weight-black font-weight-black text-center caption font-weight-bold">
                                                        TOTAL
                                                    </td>
                                                    <td class="font-weight-black font-weight-black text-center caption font-weight-bold">
                                                        {{ dataRecTipVeh.total}}</td>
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
                                            <v-toolbar-title>Recaudación según tipo vehículo</v-toolbar-title>
                                            <v-spacer></v-spacer>
                                        </v-toolbar>
                                        <div id="main-rec-tip-veh" v-bind:style="{width:['100%'],height:[`300px`]}"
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
                <v-card-title>Detalle ({{ dataDashboardDetalle.length }})</v-card-title>
                <v-divider></v-divider>
                <v-card-text style="height: 400px;padding:0px">
                    <table v-if="dataDashboardDetalle.length > 0" border="1" cellspacing="0" cellpadding="0" class="mt-3">
                        <thead>
                            <tr>
                                <th class="text-center" style="widht:8px">
                                    NRO
                                </th>
                                <th class="text-center">
                                    DNI
                                </th>
                                <th class="text-center">
                                    Nombres
                                </th>
                                <th class="text-center">
                                    Fecha ingreso
                                </th>
                                <th class="text-center">
                                    Fecha liberado
                                </th>                               
                                <th class="text-center">
                                    Tipo papeleta
                                </th>
                                <th class="text-center">
                                    Papeleta
                                </th>
                                <th class="text-center">
                                    Estado
                                </th>
                                <th class="text-center">
                                    Situación
                                </th>
                                <th class="text-center">
                                    Placa
                                </th>
                                <th class="text-center">
                                    Tip. vehi.
                                </th>
                                <th class="text-center">
                                    Ind. grua
                                </th>
                                <th class="text-center">
                                    Dias inter.
                                </th>
                                <th class="text-center">
                                    Nro. de O.L.
                                </th>
                                <th class="text-center">
                                    Monto total
                                </th>                                
                                <th class="text-center">
                                    Motivo
                                </th>
                                <th class="text-center">
                                    Correo
                                </th>
                            </tr>
                        </thead>
                        <tbody style="font-size:0.7rem !important">
                            <tr v-for="(item,index) in dataDashboardDetalle" :key="index">
                                <td class="text-center">
                                    {{ index+1 }}
                                </td>
                                <td class="text-center">
                                    {{ item.dni }}
                                </td>
                                <td class="text-center">
                                    {{ item.nombre }}
                                </td>
                                <td class="text-center">
                                    {{ item.fechaingreso }}
                                </td>
                                <td class="text-center">
                                    {{ item.fechaliberado }}
                                </td>                                
                                <td class="text-center">
                                    {{ item.lista_papeleta.tipopap }}
                                </td>
                                <td class="text-center">
                                    {{ item.papeleta }}
                                </td>
                                <td class="text-center">
                                    {{ item.Estado }}
                                </td>
                                <td class="text-center">
                                    {{ item.situacion }}
                                </td>
                                <td class="text-center">
                                    {{ item.placa }}
                                </td>
                                <td class="text-center">
                                    {{ item.tipo_vehiculo.descripcion }}
                                </td>
                                <td class="text-center">
                                    {{ item.servicio_grua }}
                                </td>
                                <td class="text-center">
                                    {{ item.diasinternado }}
                                </td>
                                <td class="text-center">
                                    {{ item.nro_ordenlibertad }}
                                </td>
                               <td>
                                    <v-btn small @click="showDetalleMontoDeposito(item)" outlined rounded color="grey" dark> {{ item.total_monto }}</v-btn>                           
                                </td> 
                                <td class="text-center">
                                    {{ item.motivoingreso }}
                                </td>
                                <td class="text-center">
                                    {{ item.correo }}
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

        
        <detalle-monto-deposito
        :dialog="dialogDetalleMontoDeposito"
        @close_modal_montos="dialogDetalleMontoDeposito=false"
        :id_deposito="id_deposito"
        v-if="dialogDetalleMontoDeposito"
        ></detalle-monto-deposito> 

    </v-container>
</template>

<script>
    import DetalleMontoDeposito from '../components/DetalleMontoDeposito'
    export default {
        components: {                        
            DetalleMontoDeposito
        },
        data() {
            return {
                size: 45,
                tab: null,               
                chartVehIng: null,
                chartVehRet: null,
                chartVehIngRet: null,
                chartRecaPer: null,
                chartRecTipVeh: null,
                menuFechaDesde: false,
                menuFechaHasta: false,
                periodoMin: null,
                periodoMax: null,
                heightDefault: '250',
                heightChart: 0,
                showLoader: false,
                showDashboardDetalle: false,                
                dataVehIng: {
                    data: [],
                    data2: [],
                    total: 0,
                    total2: 0,
                    labels: [],
                    values: [],
                },
                dataVehRet: {
                    data: [],
                    total: 0,
                    labels: [],
                    values: [],
                },
                dataVehIngDia: {
                    data: [],
                    total: 0
                },
                dataVehIngDiaTipVeh: {
                    data: [],
                    total: 0
                },
                dataVehRetDia: {
                    data: [],
                    total_ingreso: 0,
                    total_salida: 0,
                    labels: [],
                    ingresos: [],
                    salidas: [],

                },
                dataRecDep: {
                    data: [],
                    data2: [],
                    recaudacion_ctc: 0,
                    recaudacion_muni: 0,
                    tupa: 0,
                    papeleta: 0,
                },
                dataVehPenLib: {
                    data: [],
                    total_cantidad: 0,
                    total_gravamen: 0,
                    total_ol: 0,
                    total_guardiania: 0,
                    total_grua: 0,
                    total_total: 0,
                },
                dataVehIngRet: {
                    labels: [],
                    ingresos: [],
                    salidas: [],
                },
                dataRecPer: {
                    labels: [],
                    values: [],                    
                },
                dataRecTipVeh: {
                    data: [],
                    total: 0,
                    labels: [],
                    values: [],
                },
                filters: {},
                dataDashboardDetalle: [],
                periodos: [],
                dialogDetalleMontoDeposito: false,
                id_deposito: null,
                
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
            showDetalleMontoDeposito(item){                          
                if(item.id_deposito){
                    this.id_deposito = item.id_deposito
                    this.dialogDetalleMontoDeposito = true 
                }else{
                    alert('No tiene número de ID DEPOSITO')
                }                               
            },
            getReca() {
                this.getRecDep();
                this.getRecTipVeh();
            },
            getNumbers: function (start, stop) {
                return new Array(stop - start).fill(start).map((n, i) => n + i);
            },
            async initChart() {
                window.addEventListener("resize", this.resiseChart);
            },
            getDetalleVehIngTipVeh(id){
                this.filters.mes = id
                this.getVehIngTipVeh();
                this.getDashboardDetalle('ingresados',id)
            },
            async initDashboard() {
                await this.getVehIng();
                await this.getVehRet();
                await this.getVehIngDia();
                await this.getVehRetDia();
                await this.getVehIngRet();                
                this.initChart();
            },            
            async initDashboardReca() {                
                await this.getRecaPer();   
                this.getRecDep();
                this.getRecTipVeh();             
                this.initChart();
            },
            getIngRetByMes(){
                this.getVehIngDia();
                this.getVehRetDia();
            },
            async getVehIng() {
                this.showLoader = true
                axios.post('api/dashboard/vehiculosIngresados', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataVehIng.data = response.data.data
                        this.dataVehIng.total = response.data.total
                        this.dataVehIng.labels = response.data.labels
                        this.dataVehIng.values = response.data.values
                        this.showGraVehIng();
                        this.getVehIngTipVeh();
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getVehIngTipVeh() {
                this.showLoader = true
                axios.post('api/dashboard/vehiculosIngresadosVehiculos', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataVehIngDiaTipVeh.data = response.data.data
                        this.dataVehIngDiaTipVeh.total = response.data.total
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getVehRet() {
                this.showLoader = true
                axios.post('api/dashboard/vehiculosRetirados', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataVehRet.data = response.data.data
                        this.dataVehRet.total = response.data.total
                        this.dataVehRet.labels = response.data.labels
                        this.dataVehRet.values = response.data.values
                        this.showGraVehRet();
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getVehIngDia() {
                this.showLoader = true
                axios.post('api/dashboard/byDiasIngresados', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataVehIngDia.data = response.data.data
                        this.dataVehIngDia.total = response.data.total
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getVehRetDia() {
                this.showLoader = true
                axios.post('api/dashboard/byDiasRetirados', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataVehRetDia.data = response.data.data
                        this.dataVehRetDia.total = response.data.total
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getRecDep() {
                this.showLoader = true
                axios.post('api/dashboard/recaudacionDeposito', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataRecDep.data = response.data.data
                        this.dataRecDep.data2 = response.data.data2
                        this.dataRecDep.recaudacion_ctc = response.data.recaudacion_ctc,
                        this.dataRecDep.recaudacion_muni = response.data.recaudacion_muni,
                        this.dataRecDep.tupa = response.data.tupa,
                        this.dataRecDep.papeleta = response.data.papeleta
                        this.dataRecDep.total_por_participacion = response.data.total_por_participacion
                        this.dataRecDep.total_mdc = response.data.total_mdc
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getRecTipVeh() {
                this.showLoader = true
                axios.post('api/dashboard/recaudacionByTipoVehiculo', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataRecTipVeh.data = response.data.data
                        this.dataRecTipVeh.total = response.data.total
                        this.dataRecTipVeh.labels = response.data.labels
                        this.dataRecTipVeh.values = response.data.values
                        this.showGraRecTipVeh();
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getVehIngRet() {
                this.showLoader = true
                axios.post('api/dashboard/resumenVehiculosIR', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataVehIngRet.labels = response.data.labels
                        this.dataVehIngRet.ingresos = response.data.ingresos,
                        this.dataVehIngRet.salidas = response.data.salidas,
                        this.showGraVehIngRet()
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },
            async getRecaPer() {
                this.showLoader = true
                axios.post('api/dashboard/recaudacionByPeriodo', this.filters)
                    .then(response => {
                        this.showLoader = false
                        this.dataRecPer.labels = response.data.labels
                        this.dataRecPer.values = response.data.values,                        
                        this.showGraRecPer()
                    })
                    .catch(error => {
                        this.showLoader = false
                        console.log(error)
                    })
            },           
            async showGraVehIngRet() {

                const self = this;

                self.chartVehIngRet = null;

                self.chartVehIngRet = echarts.init(document.getElementById("main6"));

                var option = {
                    legend: {
                        data: ['Internado', 'Liberado']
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
                        data: self.dataVehIngRet.labels,
                        axisLabel: {
                            fontSize: 9,
                            //rotate:70
                        }
                    },
                    series: [{
                            name: "Internado",
                            type: "bar",
                            //barWidth: 17,
                            itemStyle: {
                                color: 'red'
                            },
                            data: self.dataVehIngRet.ingresos,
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
                            name: "Liberado",
                            type: "bar",
                            //barWidth: 17,
                            itemStyle: {
                                color: 'blue'
                            },
                            data: self.dataVehIngRet.salidas,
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

                self.chartVehIngRet.setOption(option);
            },
            async showGraVehIng() {

                const self = this;

                self.chartVehIng = null;

                self.chartVehIng = echarts.init(document.getElementById("main3"));

                var option = {                   
                    grid: {
                        top: "10%",
                        left: "3%",
                        right: "4%",
                        bottom: "2%",
                        containLabel: true
                    },
                    yAxis: {
                        type: "value",
                        boundaryGap: [0, 0.01]
                    },
                    xAxis: {
                        type: "category",
                        data: self.dataVehIng.labels,
                        axisLabel: {
                            fontSize: 9,
                            rotate: (self.$vuetify.breakpoint.mobile) ? 70 : 70
                        }
                    },
                    series: [{
                        name: "Montos",
                        type: "bar",
                        //barWidth: 17,
                        itemStyle: {
                            color: '#78909C'
                        },
                        data: this.dataVehIng.values,                        
                        label: {
                            normal: {
                                show: true,
                                position: "center",
                                verticalAlign: 'middle',
                                position: 'top',
                            }
                        }
                    }, ]
                };

                self.chartVehIng.setOption(option);
            },
            async showGraVehRet() {

                const self = this;

                self.chartVehRet= null;

                self.chartVehRet= echarts.init(document.getElementById("main4"));

                var option = {                    
                    grid: {
                        top: "10%",
                        left: "3%",
                        right: "4%",
                        bottom: "2%",
                        containLabel: true
                    },
                    yAxis: {
                        type: "value",
                        boundaryGap: [0, 0.01]
                    },
                    xAxis: {
                        type: "category",
                        data: self.dataVehRet.labels,
                        axisLabel: {
                            fontSize: 9,
                            rotate: (self.$vuetify.breakpoint.mobile) ? 70 : 70
                        }
                    },
                    series: [{
                        name: "Montos",
                        type: "bar",
                        //barWidth: 17,
                        itemStyle: {
                            color: '#78909C'
                        },
                        data: this.dataVehRet.values,                       
                        label: {
                            normal: {
                                show: true,
                                position: "center",
                                verticalAlign: 'middle',
                                position: 'top',
                            }
                        }
                    }, ]
                };

                self.chartVehRet.setOption(option);
            },
            async showGraRecPer() {

                const self = this;

                self.chartRecaPer = null;

                self.chartRecaPer = echarts.init(document.getElementById("main-reca"));

                var option = {                   
                    grid: {
                        top: "10%",
                        left: "3%",
                        right: "4%",
                        bottom: "2%",
                        containLabel: true
                    },
                    yAxis: {
                        type: "value",
                        boundaryGap: [0, 0.01]
                    },
                    xAxis: {
                        type: "category",
                        data: self.dataRecPer.labels,
                        axisLabel: {
                            fontSize: 9,
                            rotate: (self.$vuetify.breakpoint.mobile) ? 70 : 70
                        }
                    },
                    series: [{
                        name: "Montos",
                        type: "bar",
                        //barWidth: 17,
                        itemStyle: {
                            color: '#78909C'
                        },
                        data: this.dataRecPer.values,                        
                        label: {
                            normal: {
                                show: true,
                                position: "center",
                                verticalAlign: 'middle',
                                position: 'top',
                            }
                        }
                    }, ]
                };

                self.chartRecaPer.setOption(option);
            },

            async showGraRecTipVeh() {

                const self = this;

                self.chartRecTipVeh= null;

                self.chartRecTipVeh= echarts.init(document.getElementById("main-rec-tip-veh"));

                var option = {                    
                    grid: {
                        top: "10%",
                        left: "3%",
                        right: "4%",
                        bottom: "2%",
                        containLabel: true
                    },
                    yAxis: {
                        type: "value",
                        boundaryGap: [0, 0.01]
                    },
                    xAxis: {
                        type: "category",
                        data: self.dataRecTipVeh.labels,
                        axisLabel: {
                            fontSize: 9,
                            rotate: (self.$vuetify.breakpoint.mobile) ? 70 : 70
                        }
                    },
                    series: [{
                        name: "Montos",
                        type: "bar",
                        //barWidth: 17,
                        itemStyle: {
                            color: '#78909C'
                        },
                        data: this.dataRecTipVeh.values,                       
                        label: {
                            normal: {
                                show: true,
                                position: "center",
                                verticalAlign: 'middle',
                                position: 'top',
                            }
                        }
                    }, ]
                };

                self.chartRecTipVeh.setOption(option);
            },

            getDashboardDetalle(campo, valor) {

                this.showLoader = true
                const self = this

                let data = {                   
                    periodo: self.filters.periodo,
                    mes: self.filters.mes,                    
                    campo: campo,
                    valor: valor
                }
                axios.post('api/dashboard/detalle', data)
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
                self.chartVehIng.resize();
                self.chartVehRet.resize();
                self.chartVehIngRet.resize();
                self.chartRecaPer.resize();
                self.chartRecTipVeh.resize();
            },
        }
    };
</script>

<style scoped>
    td{
        border: 1px solid #A4A4A4;
    }
</style>