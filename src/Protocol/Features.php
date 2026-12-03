<?php

namespace SurrealDB\SDK\Protocol;

/**
 * The catalogue of features known to the SDK, including the SurrealDB version
 * in which each became available. Mirrors the JS `Features` registry.
 */
final class Features
{
    public static function liveQueries(): Feature
    {
        return new Feature('live-queries');
    }

    public static function sessions(): Feature
    {
        return new Feature('sessions', '3.0.0');
    }

    public static function api(): Feature
    {
        return new Feature('api', '3.0.0');
    }

    public static function refreshTokens(): Feature
    {
        return new Feature('refresh-tokens', '3.0.0');
    }

    public static function transactions(): Feature
    {
        return new Feature('transactions', '3.0.0');
    }

    /** ISO GQL graph queries through the `gql` RPC method. */
    public static function gql(): Feature
    {
        return new Feature('gql', '3.2.0');
    }

    /** GraphQL through the `graphql` RPC method. */
    public static function graphql(): Feature
    {
        return new Feature('graphql', '3.2.0');
    }

    /**
     * Bound parameters in a `LIVE SELECT`. SurrealDB 2.x evaluates a live
     * query's condition for each notification, after the request's bindings
     * are gone.
     */
    public static function liveQueryBindings(): Feature
    {
        return new Feature('live-query-bindings', '3.0.0');
    }

    /** Sending {@see \SurrealDB\SDK\Types\Set} values (CBOR tag 56). */
    public static function sets(): Feature
    {
        return new Feature('sets', '3.0.0');
    }

    /** Sending {@see \SurrealDB\SDK\Types\File} values (CBOR tag 55). */
    public static function files(): Feature
    {
        return new Feature('files', '3.0.0');
    }

    public static function exportImportRaw(): Feature
    {
        return new Feature('export-import-raw');
    }

    /**
     * @deprecated SurrealDB 4.0 removed SurrealML, so this feature is available only against a
     * server on SurrealDB 3.x or earlier. It will be removed in the next major version.
     */
    public static function surrealMl(): Feature
    {
        return new Feature('surreal-ml');
    }
}
