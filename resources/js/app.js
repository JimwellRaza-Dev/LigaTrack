import { createApp } from 'vue'

const app = createApp({});


import Login from './Auth/Login.vue'
app.component('login', Login);



// ADMIN --------------------------- ADMIN -----------------------------------------------------------------

import Left_Navigation from './Admin/Components/Left_Navigation.vue';
import Bottom_Navigation from './Admin/Components/Bottom_Navigation.vue';
import Create_Account from './Admin/Forms/Create_Account.vue';


app.component('left-navigation', Left_Navigation);
app.component('bottom-navigation', Bottom_Navigation);
app.component('create-account', Create_Account);


// MANAGEMENT --------------------------- MANAGEMENT -----------------------------------------------------------------

import Home_Dashboard from './Management/Home_Dashboard.vue';
import Scoreboard from './Management/Scoreboard.vue';
import Leagues_List from './Management/Leagues_List.vue';
import Divisions_List from './Management/Divisions_List.vue';
import Division_Details from './Management/Division_Details.vue';
import Team_Players_List from './Management/Team_Players_List.vue';

import Management_Bottom_Navigation from './Management/Components/Management_Bottom_Navigation.vue';
import Management_Left_Navigation from './Management/Components/Management_Left_Navigation.vue';



app.component('home-dashboard', Home_Dashboard);
app.component('scoreboard', Scoreboard);
app.component('leagues-list', Leagues_List);
app.component('divisions-list', Divisions_List);
app.component('division-details', Division_Details);
app.component('team-players-list', Team_Players_List);


app.component('management-left-navigation', Management_Left_Navigation);
app.component('management-bottom-navigation', Management_Bottom_Navigation);



import Lucky_Lottery_Picker from './Management/Lucky_Lottery_Picker.vue';
app.component('lucky-lottery-picker', Lucky_Lottery_Picker);



app.mount('#app');