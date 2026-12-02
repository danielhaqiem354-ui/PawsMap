package com.ainadanielammar.pawsmap.ui.theme

import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.darkColorScheme
import androidx.compose.material3.lightColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.graphics.Color

private val DarkColorScheme = darkColorScheme(
    primary = SageGreen,
    onPrimary = DeepForest,

    secondary = LightOrange,
    onSecondary = NightForest,

    tertiary = RescueRed,
    onTertiary = Color.White,

    background = NightForest,
    onBackground = NightCream,

    surface = DeepForest,
    onSurface = NightCream
)

private val LightColorScheme = lightColorScheme(
    primary = ForestGreen,
    onPrimary = Color.White,

    primaryContainer = SageGreen,
    onPrimaryContainer = DeepForest,

    secondary = WarmOrange,
    onSecondary = DeepForest,

    tertiary = RescueRed,
    onTertiary = Color.White,

    background = Cream,
    onBackground = DeepForest,

    surface = Color.White,
    onSurface = DeepForest
)

@Composable
fun PawsMapTheme(
    darkTheme: Boolean = isSystemInDarkTheme(),
    content: @Composable () -> Unit
) {
    val colorScheme = if (darkTheme) DarkColorScheme else LightColorScheme

    MaterialTheme(
        colorScheme = colorScheme,
        typography = Typography,
        content = content
    )
}