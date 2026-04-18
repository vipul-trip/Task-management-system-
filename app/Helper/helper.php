<?php



function getUser()
{
	$user = User::getall();
	return $user;
}