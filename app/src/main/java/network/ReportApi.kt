package com.ainadanielammar.pawsmap.network

import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.POST

interface ReportApi {

    @POST("reports.php")
    suspend fun submitReport(
        @Body report: ReportRequest
    ): Response<ReportResponse>
}

data class ReportResponse(
    val success: Boolean,
    val message: String?
)


