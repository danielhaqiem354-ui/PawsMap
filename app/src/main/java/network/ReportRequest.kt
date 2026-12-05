package com.ainadanielammar.pawsmap.network

data class ReportRequest(
    val username: String,
    val category: String,
    val description: String,
    val latitude: Double,
    val longitude: Double,
    val device_info: String
)
