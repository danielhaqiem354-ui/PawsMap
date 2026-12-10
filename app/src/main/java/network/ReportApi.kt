package com.ainadanielammar.pawsmap.network

import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST

interface ReportApi {

    @POST("reports.php")
    suspend fun submitReport(
        @Body report: ReportRequest
    ): Response<ReportResponse>

    @GET("reports.php")
    suspend fun getReports(): Response<List<ReportResponse>>
}

data class ReportResponse(
    val id: Int?,
    val username: String?,
    val category: String?,
    val description: String?,
    val latitude: Double?,
    val longitude: Double?,
    val device_info: String?,
    val created_at: String?
)
