package com.ainadanielammar.pawsmap

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.runtime.saveable.rememberSaveable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import com.ainadanielammar.pawsmap.ui.theme.PawsMapTheme

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()

        setContent {
            PawsMapTheme {
                PawsMapApp()
            }
        }
    }
}

@Composable
fun PawsMapApp() {
    var showReportForm by rememberSaveable { mutableStateOf(false) }

    if (showReportForm) {
        ReportAnimalScreen(onBack = { showReportForm = false })
    } else {
        PawsMapHome(onReportClick = { showReportForm = true })
    }
}

@Composable
fun PawsMapHome(onReportClick: () -> Unit) {
    Column(
        modifier = Modifier
            .fillMaxSize()
            .padding(24.dp),
        horizontalAlignment = Alignment.CenterHorizontally,
        verticalArrangement = Arrangement.Center
    ) {
        Text(
            text = "PawsMap",
            style = MaterialTheme.typography.displaySmall,
            fontWeight = FontWeight.Bold
        )

        Spacer(modifier = Modifier.height(12.dp))

        Text("Community Stray Animal Map")

        Spacer(modifier = Modifier.height(32.dp))

        Button(onClick = { }) {
            Text("Open Map")
        }

        Spacer(modifier = Modifier.height(12.dp))

        Button(onClick = onReportClick) {
            Text("Report Animal")
        }
    }
}

@Composable
fun ReportAnimalScreen(onBack: () -> Unit) {
    var username by rememberSaveable { mutableStateOf("") }
    var category by rememberSaveable { mutableStateOf("Needs Help") }
    var description by rememberSaveable { mutableStateOf("") }
    var message by rememberSaveable { mutableStateOf("") }

    Column(
        modifier = Modifier
            .fillMaxSize()
            .verticalScroll(rememberScrollState())
            .padding(24.dp),
        horizontalAlignment = Alignment.CenterHorizontally
    ) {
        Text(
            text = "Report Animal",
            style = MaterialTheme.typography.headlineMedium,
            fontWeight = FontWeight.Bold
        )

        Spacer(modifier = Modifier.height(20.dp))

        OutlinedTextField(
            value = username,
            onValueChange = { username = it },
            label = { Text("Your name") },
            modifier = Modifier.fillMaxWidth()
        )

        Spacer(modifier = Modifier.height(16.dp))

        Text("Report category", fontWeight = FontWeight.Bold)

        listOf("Needs Help", "Feeding Spot", "Up for Adoption").forEach { item ->
            Row(
                verticalAlignment = Alignment.CenterVertically,
                modifier = Modifier.fillMaxWidth()
            ) {
                RadioButton(
                    selected = category == item,
                    onClick = { category = item }
                )
                Text(item)
            }
        }

        Spacer(modifier = Modifier.height(12.dp))

        OutlinedTextField(
            value = description,
            onValueChange = { description = it },
            label = { Text("Animal details / condition") },
            modifier = Modifier.fillMaxWidth(),
            minLines = 3
        )

        Spacer(modifier = Modifier.height(20.dp))

        Button(
            onClick = {
                message = if (username.isBlank() || description.isBlank()) {
                    "Please complete your name and animal details."
                } else {
                    "Report completed. GPS and server submission will be added later."
                }
            },
            modifier = Modifier.fillMaxWidth()
        ) {
            Text("Submit Report")
        }

        if (message.isNotEmpty()) {
            Spacer(modifier = Modifier.height(16.dp))
            Text(message)
        }

        Spacer(modifier = Modifier.height(12.dp))

        OutlinedButton(onClick = onBack) {
            Text("Back")
        }
    }
}