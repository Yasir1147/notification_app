@extends('layouts.shopify')

@section('content')

    <div class="pit" v-cloak>
        <v-app :dark="globals.dark">
            {{--<v-navigation-drawer app></v-navigation-drawer>--}}
            {{--<v-toolbar app></v-toolbar>--}}
            <v-content>
                <navigationdrawer></navigationdrawer>
                <rightbar></rightbar>
                <v-container fluid pa-0 pr-5 style="position: relative">
                    <router-view :key="$route.fullPath"></router-view>
                </v-container>
            </v-content>
        </v-app>
    </div>

@endsection