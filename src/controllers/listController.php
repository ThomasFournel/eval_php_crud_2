<?php

$tripList = (new Models\Trip())->findAll();

renderView('trips/list', ['tripList' => $tripList]);
